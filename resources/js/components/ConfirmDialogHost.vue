<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import { Loader2 } from '@lucide/vue'
import { useConfirm } from '@/composables/useConfirm'

const { state, accept, cancel } = useConfirm()
</script>

<template>
    <Dialog :open="state.open" @update:open="(v: boolean) => { if (!v) cancel() }">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>{{ state.title }}</DialogTitle>
                <DialogDescription>{{ state.description }}</DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" :disabled="state.loading" @click="cancel">
                    {{ state.cancelLabel }}
                </Button>
                <Button
                    :variant="state.destructive ? 'destructive' : 'default'"
                    :disabled="state.loading"
                    @click="accept"
                >
                    <Loader2 v-if="state.loading" class="size-4 animate-spin" />
                    {{ state.confirmLabel }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
