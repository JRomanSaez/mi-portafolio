import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotifyStore = defineStore('notify', () => {
    const show = ref(false)
    const type = ref('success') // success | failed
    const message = ref('')
    let timer = null

    const hide = () => {
        show.value = false
        if (timer) {
            clearTimeout(timer)
            timer = null
        }
    }

    const display = (newType, text) => {
        hide()

        type.value = newType
        message.value = text
        show.value = true

        timer = setTimeout(() => {
            hide()
        }, 3000) // ⏱ SIEMPRE 3s
    }

    const success = (text) => display('success', text)
    const failed = (text) => display('failed', text)

    return {
        // state
        show,
        type,
        message,

        // actions
        success,
        failed,
        hide,
    }
})
