<script>
import { usePage } from '@inertiajs/vue3';
import Ico from '../../components/Ico.vue';

export default {
    components: {
        Ico
    },

    data() {
        return {
            // HOME
            homeURL: '/',
            homeDescription: 'Домой',

            descriptions: [
                {
                    code: 400,
                    title: 'Некорректный запрос',
                    message: 'Сервер не смог обработать запрос.',
                },
                {
                    code: 401,
                    title: 'Требуется авторизация',
                    message: 'Для доступа к этой странице необходимо войти в систему.',
                },
                {
                    code: 403,
                    title: 'Доступ запрещён',
                    message: 'У вас недостаточно прав для просмотра этой страницы. Обратитесь к администратору, если считаете, что это ошибка.',
                },
                {
                    code: 404,
                    title: 'Страница не найдена',
                    message: 'Возможно, адрес указан неверно. Проверьте ссылку или вернитесь на главную.',
                },
                {
                    code: 405,
                    title: 'Метод не поддерживается',
                    message: 'Сервер не поддерживает данный способ обращения к странице.',
                },
                {
                    code: 408,
                    title: 'Время ожидания истекло',
                    message: 'Сервер слишком долго ожидал выполнения запроса. Попробуйте ещё раз.',
                },
                {
                    code: 409,
                    title: 'Конфликт данных',
                    message: 'Запрос не может быть выполнен из-за конфликта с текущим состоянием данных. Обновите страницу и повторите попытку.',
                },
                {
                    code: 419,
                    title: 'Сессия истекла',
                    message: 'Время вашей сессии истекло. Обновите страницу или войдите в систему заново.',
                },
                {
                    code: 422,
                    title: 'Ошибка проверки данных',
                    message: 'Переданные данные не прошли проверку. Проверьте заполненные поля и попробуйте снова.',
                },
                {
                    code: 429,
                    title: 'Слишком много запросов',
                    message: 'Вы отправляете запросы слишком часто. Немного подождите и попробуйте снова.',
                },
                {
                    code: 500,
                    title: 'Внутренняя ошибка сервера',
                    message: 'На сервере произошла непредвиденная ошибка. Попробуйте позже.',
                },
                {
                    code: 501,
                    title: 'Функция не поддерживается',
                    message: 'Сервер пока не поддерживает запрошенную функциональность.',
                },
                {
                    code: 502,
                    title: 'Ошибка соединения',
                    message: 'Сервер получил некорректный ответ от другого сервера. Попробуйте повторить запрос позже.',
                },
                {
                    code: 503,
                    title: 'Сервис временно недоступен',
                    message: 'Сейчас сервис не может обработать ваш запрос. Попробуйте позже.',
                },
                {
                    code: 504,
                    title: 'Сервер не отвечает',
                    message: 'Истекло время ожидания ответа от другого сервера. Попробуйте повторить запрос позже.',
                },
            ],
        }
    },

    computed: {
        status() {
            const statusCode = usePage().props.statusCode

            return {
                ...this.descriptions.find(desc => desc.code === statusCode) ?? 'Статус не определён',
                techMessage: usePage().props.message
            }
        },
    }
}
</script>

<template>
    <div class="http-status-wrapper">
        <div class="relative">
            <Ico type="bird" class="absolute"/>
            <h2 class="leading-none">
                {{ status.code }}
            </h2>
        </div>
        <p>
            {{ status.techMessage }}
        </p>

        <div class="bg-blue-50 rounded-xl flex flex-col justify-center items-center p-3! drop-shadow-md">
            <p>
                {{ status.message }}
            </p>

            <a :href="homeURL"> {{ homeDescription }} </a>
        </div>
    </div>
</template>

<style lang="sass" scoped>
.http-status-wrapper
    width: 100vw
    height: 100vh
    background: white
    color: black

    display: flex
    flex-direction: column
    align-items: center
    justify-content: center
    gap: 10px

    h2
        font-size: 160px
        color: red

    p, a
        font-size: 16px

    .ico-container
        width: 70px
        height: fit-content
        left: -70px
        top: 50px
        color: var(--color-blue-700)
</style>
