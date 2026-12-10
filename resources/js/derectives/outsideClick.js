export let outsideClick = {
    mounted(el, binding) {
        const options = typeof binding.value === 'function'
            ? { handler: binding.value }
            : binding.value

        if (!options || typeof options.handler !== 'function') return

        el.clickOutsideEvent = function (event) {
            // Клик внутри самого элемента
            if (el.contains(event.target)) return

            // Обычный outsideClick
            if (!el.classList.contains('popup')) {
                options.handler(event)
                return
            }

            // Вложенные попапы
            const popups = [...document.querySelectorAll('.popup')]
            const currentIndex = popups.indexOf(el)

            if (currentIndex === -1) {
                options.handler(event)
                return
            }

            // Проверяем попапы, открытые после текущего
            const childPopups = popups.slice(currentIndex + 1)

            const isInsideChild = childPopups.some(popup =>
                popup.contains(event.target)
            )

            if (!isInsideChild) {
                options.handler(event)
            }
        }

        document.body.addEventListener('click', el.clickOutsideEvent)
    },

    unmounted(el) {
        document.body.removeEventListener('click', el.clickOutsideEvent)
    }
}
