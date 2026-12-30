import { reactive } from 'vue'

export interface ConfirmOptions {
    title: string
    description: string
    confirmLabel?: string
    cancelLabel?: string
    destructive?: boolean
}

interface ConfirmState {
    open: boolean
    title: string
    description: string
    confirmLabel: string
    cancelLabel: string
    destructive: boolean
    loading: boolean
}

const state = reactive<ConfirmState>({
    open: false,
    title: '',
    description: '',
    confirmLabel: 'Confirm',
    cancelLabel: 'Cancel',
    destructive: false,
    loading: false,
})

let resolver: ((value: boolean) => void) | null = null

export function useConfirm() {
    function confirm(options: ConfirmOptions): Promise<boolean> {
        state.title = options.title
        state.description = options.description
        state.confirmLabel = options.confirmLabel ?? 'Confirm'
        state.cancelLabel = options.cancelLabel ?? 'Cancel'
        state.destructive = options.destructive ?? false
        state.loading = false
        state.open = true

        return new Promise<boolean>((resolve) => {
            resolver = resolve
        })
    }

    function accept() {
        state.loading = true
        resolver?.(true)
        resolver = null
    }

    function cancel() {
        state.open = false
        state.loading = false
        resolver?.(false)
        resolver = null
    }

    function close() {
        state.open = false
        state.loading = false
        if (resolver) {
            resolver(false)
            resolver = null
        }
    }

    function setLoading(value: boolean) {
        state.loading = value
    }

    return { state, confirm, accept, cancel, close, setLoading }
}
