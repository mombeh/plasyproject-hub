<script setup lang="ts">
import { watch } from 'vue';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import type { JSONContent } from '@tiptap/core';

const props = defineProps<{
    content: JSONContent;
}>();

const editor = useEditor({
    content: props.content,
    editable: false,
    extensions: [
        StarterKit,
        Underline,
        Link.configure({
            openOnClick: true,
            HTMLAttributes: {
                class: 'text-primary underline',
                rel: 'noopener noreferrer',
                target: '_blank',
            },
        }),
        Image.configure({
            HTMLAttributes: {
                class: 'max-w-full h-auto rounded-xl',
            },
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-lg max-w-none dark:prose-invert',
        },
    },
});

watch(
    () => props.content,
    (content) => {
        if (!editor.value) return;

        editor.value.commands.setContent(content);
    },
);
</script>

<template>
    <EditorContent :editor="editor" />
</template>
