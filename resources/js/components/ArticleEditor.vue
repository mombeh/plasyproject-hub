<script setup lang="ts">
import { watch } from 'vue';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import type { JSONContent } from '@tiptap/core';

const props = defineProps<{
    modelValue: JSONContent | null;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: JSONContent];
}>();

const editor = useEditor({
    content: props.modelValue ?? {
        type: 'doc',
        content: [{ type: 'paragraph' }],
    },
    extensions: [
        StarterKit,
        Underline,
        Link.configure({
            openOnClick: false,
            HTMLAttributes: {
                class: 'text-blue-600 underline',
            },
        }),
        Image.configure({
            HTMLAttributes: {
                class: 'max-w-full rounded-lg',
            },
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-sm max-w-none min-h-[300px] p-4 focus:outline-none dark:prose-invert',
        },
    },
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getJSON());
    },
});

watch(
    () => props.modelValue,
    (value) => {
        if (!editor.value || !value) return;

        if (JSON.stringify(editor.value.getJSON()) !== JSON.stringify(value)) {
            editor.value.commands.setContent(value);
        }
    },
);

function addLink() {
    if (!editor.value) return;

    const previousUrl = editor.value.getAttributes('link').href;
    const url = window.prompt('Enter the link URL:', previousUrl);

    if (url === null) return;

    if (url === '') {
        editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
        return;
    }

    editor.value
        .chain()
        .focus()
        .extendMarkRange('link')
        .setLink({ href: url })
        .run();
}

function addImage() {
    if (!editor.value) return;

    const url = window.prompt('Enter the image URL:');

    if (!url) return;

    editor.value.chain().focus().setImage({ src: url }).run();
}
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-border bg-background">
        <div
            v-if="editor"
            class="flex flex-wrap gap-1 border-b border-border bg-muted/40 p-2"
        >
            <button
                v-for="tool in [
                    {
                        label: 'B',
                        action: () =>
                            editor?.chain().focus().toggleBold().run(),
                        active: editor.isActive('bold'),
                    },
                    {
                        label: 'I',
                        action: () =>
                            editor?.chain().focus().toggleItalic().run(),
                        active: editor.isActive('italic'),
                    },
                    {
                        label: 'U',
                        action: () =>
                            editor?.chain().focus().toggleUnderline().run(),
                        active: editor.isActive('underline'),
                    },
                ]"
                :key="tool.label"
                type="button"
                :class="[
                    'min-w-9 rounded px-3 py-2 text-sm font-semibold hover:bg-muted',
                    tool.active ? 'bg-primary/10 text-primary' : '',
                ]"
                @click="tool.action"
            >
                {{ tool.label }}
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="
                    editor.chain().focus().toggleHeading({ level: 2 }).run()
                "
            >
                H2
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="
                    editor.chain().focus().toggleHeading({ level: 3 }).run()
                "
            >
                H3
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="editor.chain().focus().toggleBulletList().run()"
            >
                • List
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="editor.chain().focus().toggleOrderedList().run()"
            >
                1. List
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="addLink"
            >
                Link
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="addImage"
            >
                Image URL
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="editor.chain().focus().undo().run()"
            >
                Undo
            </button>

            <button
                type="button"
                class="rounded px-3 py-2 text-sm hover:bg-muted"
                @click="editor.chain().focus().redo().run()"
            >
                Redo
            </button>
        </div>

        <EditorContent :editor="editor" />
    </div>
</template>
