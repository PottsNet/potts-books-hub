<?php

declare(strict_types=1);

use Fisharebest\Webtrees\I18N;
use Fisharebest\Webtrees\Menu;
use Fisharebest\Webtrees\Module\AbstractModule;
use Fisharebest\Webtrees\Module\ModuleCustomInterface;
use Fisharebest\Webtrees\Module\ModuleCustomTrait;
use Fisharebest\Webtrees\Module\ModuleGlobalInterface;
use Fisharebest\Webtrees\Module\ModuleGlobalTrait;
use Fisharebest\Webtrees\Module\ModuleMenuInterface;
use Fisharebest\Webtrees\Module\ModuleMenuTrait;
use Fisharebest\Webtrees\Registry;
use Fisharebest\Webtrees\Services\ModuleService;
use Fisharebest\Webtrees\Tree;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

return new class extends AbstractModule implements ModuleCustomInterface, ModuleMenuInterface, ModuleGlobalInterface, RequestHandlerInterface {
    use ModuleCustomTrait;
    use ModuleMenuTrait;
    use ModuleGlobalTrait;

    private const CUSTOM_VERSION = '1.0.1';
    private const ROUTE_URL = '/tree/{tree}/potts-books-hub/{book}';
    private const GITHUB_REPO_URL = 'https://github.com/PottsNet/potts-books-hub';
    private const LATEST_VERSION_URL = 'https://raw.githubusercontent.com/PottsNet/potts-books-hub/main/latest-version.txt';

    public function title(): string
    {
        return I18N::translate('Potts Books Hub');
    }

    public function description(): string
    {
        return I18N::translate('Combine installed Potts book modules under one Books menu with a dropdown.');
    }

    public function customModuleAuthorName(): string
    {
        return 'Jason Potts';
    }

    public function customModuleVersion(): string
    {
        return self::CUSTOM_VERSION;
    }

    public function customModuleSupportUrl(): string
    {
        return self::GITHUB_REPO_URL . '/issues';
    }

    public function customModuleLatestVersionUrl(): string
    {
        return self::LATEST_VERSION_URL;
    }

    public function boot(): void
    {
        Registry::routeFactory()->routeMap()->get(static::class, self::ROUTE_URL, $this);
    }

    public function resourcesFolder(): string
    {
        return __DIR__ . '/resources/';
    }

    public function defaultMenuOrder(): int
    {
        return 95;
    }

    public function getMenu(Tree $tree): ?Menu
    {
        $submenus = [];

        foreach ($this->availableBooks() as $key => $book) {
            $submenus[] = new Menu(
                I18N::translate((string) $book['label']),
                e(route(static::class, ['tree' => $tree->name(), 'book' => $key])),
                'potts-books-hub-' . $key
            );
        }

        if ($submenus === []) {
            return null;
        }

        return new Menu(
            I18N::translate('Books'),
            '#',
            $this->name(),
            [],
            $submenus
        );
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $tree = $request->getAttribute('tree');
        $book = preg_replace('/[^a-z-]/', '', (string) $request->getAttribute('book')) ?? '';
        $available = $this->availableBooks();

        if (!$tree instanceof Tree || !isset($available[$book])) {
            return response(I18N::translate('The selected book module is not available.'))->withStatus(404);
        }

        $target = $this->bookTargetUrl($request, (string) $available[$book]['path']);

        if ($target === null) {
            return response(I18N::translate('The selected book module could not be opened.'))->withStatus(500);
        }

        return redirect($target);
    }

    private function bookTargetUrl(ServerRequestInterface $request, string $bookPath): ?string
    {
        $uri = $request->getUri();
        $query = $request->getQueryParams();
        $route = $query['route'] ?? null;

        // webtrees can run with pretty URLs disabled. In that mode the routed
        // path lives in the `route` query parameter instead of the URI path.
        if (is_string($route) && $route !== '') {
            $routePath = rtrim($route, '/');
            $targetRoute = preg_replace(
                '#/potts-books-hub/[^/]+/?$#',
                $bookPath,
                $routePath
            );

            if (is_string($targetRoute) && $targetRoute !== $routePath) {
                $query['route'] = $targetRoute;

                return (string) $uri->withQuery(http_build_query($query, '', '&', PHP_QUERY_RFC3986));
            }
        }

        $path = rtrim($uri->getPath(), '/');
        $targetPath = preg_replace(
            '#/potts-books-hub/[^/]+/?$#',
            $bookPath,
            $path
        );

        if (!is_string($targetPath) || $targetPath === $path) {
            return null;
        }

        return (string) $uri->withPath($targetPath)->withQuery('');
    }

    public function headContent(): string
    {
        return <<<'HTML'
<style>
/* The hub owns the top-level Books item while it is enabled. */
.menu-list-item-potts-family-books,
.menu-list-item-_potts-family-books_,
.menu-list-item-potts_family_books,
.menu-list-item-_potts_family_books_,
.menu-list-item-potts-narrative-ancestor-book,
.menu-list-item-_potts-narrative-ancestor-book_,
.menu-list-item-potts_narrative_ancestor_book,
.menu-list-item-_potts_narrative_ancestor_book_,
.menu-list-item-potts-descendant-story-book,
.menu-list-item-_potts-descendant-story-book_,
.menu-list-item-potts_descendant_story_book,
.menu-list-item-_potts_descendant_story_book_,
.potts-family-books,
._potts-family-books_,
.potts_family_books,
._potts_family_books_,
.potts-narrative-ancestor-book,
._potts-narrative-ancestor-book_,
.potts_narrative_ancestor_book,
._potts_narrative_ancestor_book_,
.potts-descendant-story-book,
._potts-descendant-story-book_,
.potts_descendant_story_book,
._potts_descendant_story_book_ {
    display: none !important;
}

.menu-list-item-potts_books_hub > a::before,
.menu-list-item-_potts_books_hub_ > a::before {
    content: "\f02d";
    font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", sans-serif;
    font-weight: 900;
    margin-right: .4rem;
}

.menu-list-item-potts-books-hub-family-books > a::before,
.menu-list-item-potts-books-hub-ancestor-story > a::before,
.menu-list-item-potts-books-hub-descendant-story > a::before {
    display: inline-block;
    width: 1.2rem;
    font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", sans-serif;
    font-weight: 900;
    margin-right: .45rem;
    text-align: center;
}
.menu-list-item-potts-books-hub-family-books > a::before { content: "\f518"; }
.menu-list-item-potts-books-hub-ancestor-story > a::before { content: "\f1da"; }
.menu-list-item-potts-books-hub-descendant-story > a::before { content: "\f542"; }
</style>
<script>
(function () {
    'use strict';

    const directBookRoutes = [
        '/family-books',
        '/potts-narrative-ancestor-book',
        '/potts-descendant-story-book'
    ];

    function isMenuArea(element) {
        return Boolean(element.closest('header, nav, .navbar, .wt-genealogy-menu, .wt-menu, [class*="menu-list"]'));
    }

    function hideDirectBookMenus() {
        document.querySelectorAll('a[href]').forEach(function (link) {
            if (!isMenuArea(link)) {
                return;
            }

            let path = '';
            let routePath = '';
            try {
                const url = new URL(link.href, window.location.href);
                path = url.pathname.replace(/\/$/, '');
                routePath = decodeURIComponent(url.searchParams.get('route') || '').replace(/\/$/, '');
            } catch (error) {
                return;
            }

            if (path.indexOf('/potts-books-hub/') !== -1 || routePath.indexOf('/potts-books-hub/') !== -1) {
                return;
            }

            const direct = directBookRoutes.some(function (route) {
                return path.endsWith(route) || routePath.endsWith(route);
            });

            if (!direct) {
                return;
            }

            // Only suppress the direct top-level menu item for one of the
            // companion book modules.  Do not hide unrelated menu entries that
            // happen to carry the current family-books route in a query string.
            const item = link.closest('li, .menu-list-item, [class*="menu-list-item"]');
            if (!item) {
                return;
            }

            const classes = String(item.className || '').toLowerCase();
            const directModuleItem = [
                'potts-family-books',
                'potts_family_books',
                'potts-narrative-ancestor-book',
                'potts_narrative_ancestor_book',
                'potts-descendant-story-book',
                'potts_descendant_story_book'
            ].some(function (name) {
                return classes.indexOf(name) !== -1;
            });

            if (!directModuleItem) {
                return;
            }

            item.style.setProperty('display', 'none', 'important');
            item.setAttribute('data-potts-books-hub-hidden', '1');
        });
    }

    function start() {
        hideDirectBookMenus();
        const observer = new MutationObserver(hideDirectBookMenus);
        observer.observe(document.documentElement, {childList: true, subtree: true});
        window.setTimeout(function () {
            observer.disconnect();
            hideDirectBookMenus();
        }, 5000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, {once: true});
    } else {
        start();
    }
}());
</script>
HTML;
    }

    /**
     * @return array<string,array{label:string,path:string}>
     */
    private function availableBooks(): array
    {
        $root = dirname(__DIR__);
        $books = [];
        $activeFolders = $this->activeModuleFolders();

        if ($this->moduleExists($root, ['potts-family-books', 'potts_family_books'], $activeFolders)) {
            $books['family-books'] = [
                'label' => 'Family Books',
                'path' => '/family-books',
            ];
        }

        if ($this->moduleExists($root, ['potts-narrative-ancestor-book', 'potts_narrative_ancestor_book'], $activeFolders)) {
            $books['ancestor-story'] = [
                'label' => 'Ancestor Story Book',
                'path' => '/potts-narrative-ancestor-book',
            ];
        }

        if ($this->moduleExists($root, ['potts-descendant-story-book', 'potts_descendant_story_book'], $activeFolders)) {
            $books['descendant-story'] = [
                'label' => 'Descendant Story Book',
                'path' => '/potts-descendant-story-book',
            ];
        }

        return $books;
    }

    /**
     * Return the folders of modules which webtrees currently considers active.
     * A null result means the module service was unavailable, in which case the
     * conservative file-system fallback is used.
     *
     * @return array<string,bool>|null
     */
    private function activeModuleFolders(): ?array
    {
        try {
            $service = Registry::container()->get(ModuleService::class);
            $folders = [];

            foreach ($service->all() as $module) {
                if (!method_exists($module, 'resourcesFolder')) {
                    continue;
                }

                try {
                    $resources = rtrim((string) $module->resourcesFolder(), "/\\");
                } catch (Throwable) {
                    continue;
                }

                if ($resources === '') {
                    continue;
                }

                $folder = basename(dirname($resources));
                if ($folder !== '') {
                    $folders[$folder] = true;
                }
            }

            return $folders;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<int,string> $folders
     * @param array<string,bool>|null $activeFolders
     */
    private function moduleExists(string $root, array $folders, ?array $activeFolders): bool
    {
        foreach ($folders as $folder) {
            if (!is_file($root . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . 'module.php')) {
                continue;
            }

            if ($activeFolders === null || isset($activeFolders[$folder])) {
                return true;
            }
        }

        return false;
    }
};
