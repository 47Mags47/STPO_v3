import { router } from '@inertiajs/vue3';

const originalVisit = router.visit.bind(router);

router.visit = (href, options = {}) => {
    const { hasFilters = false, ...rest } = options;

    if (hasFilters) {
        const filtersStorageKey = `resource-table-filters:${new URL(href, window.location.origin).pathname}`;

        try {
            const storageFilters = localStorage.getItem(filtersStorageKey);
            const urlParams = JSON.parse(storageFilters)?.urlParams ?? {};

            rest.data = {
                ...rest.data,
                ...urlParams,
            };
        } catch (error) {
            console.error('Не удалось восстановить фильтры:', error);
        }
    }

    return originalVisit(href, rest);
};
