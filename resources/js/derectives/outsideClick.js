export let outsideClick = {
    mounted(el, binding) {
        const options = typeof binding.value === 'function'
            ? { handler: binding.value }
            : binding.value

        if (!options || typeof options.handler !== 'function') return

        el.clickOutsideEvent = function (event) {
            const popups = [...document.querySelectorAll('.popup')]

            const currentIndex = popups.indexOf(el)

            if (currentIndex === -1) return

            const isInside = el.contains(event.target)

            // Попапы, открытые после текущего
            const childPopups = popups.slice(currentIndex + 1)

            const isInsideChild = childPopups.some(popup =>
                popup.contains(event.target)
            )

            if (!isInside && !isInsideChild) {
                options.handler(event)
            }
        }

        document.body.addEventListener('click', el.clickOutsideEvent)
    },

    unmounted(el) {
        document.body.removeEventListener('click', el.clickOutsideEvent)
    }
}
