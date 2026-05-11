<script setup>
import { EditorContent, useEditor } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';
import Image from '@tiptap/extension-image';
import { watch } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'Tulis konten berita di sini...' },
});
const emit = defineEmits(['update:modelValue']);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            heading: { levels: [2, 3] },
        }),
        Link.configure({
            openOnClick: false,
            autolink: true,
            HTMLAttributes: { class: 'text-brand-600 underline' },
        }),
        Placeholder.configure({ placeholder: props.placeholder }),
        Image,
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-slate max-w-none min-h-[320px] focus:outline-none px-5 py-4',
        },
    },
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML());
    },
});

// Sync jika modelValue berubah dari luar
watch(() => props.modelValue, (val) => {
    if (editor.value && val !== editor.value.getHTML()) {
        editor.value.commands.setContent(val || '', false);
    }
});

function setLink() {
    const url = window.prompt('URL:', editor.value.getAttributes('link').href || 'https://');
    if (url === null) return;
    if (url === '') {
        editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
        return;
    }
    editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
}

function addImage() {
    const url = window.prompt('URL gambar:');
    if (url) editor.value.chain().focus().setImage({ src: url }).run();
}

function btnClass(active) {
    return [
        'h-8 w-8 rounded-md grid place-items-center text-sm transition',
        active ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-ink-100',
    ];
}
</script>

<template>
    <div v-if="editor" class="rounded-xl ring-1 ring-ink-200 bg-white overflow-hidden focus-within:ring-2 focus-within:ring-brand-500">
        <!-- Toolbar -->
        <div class="flex flex-wrap items-center gap-1 px-2 py-1.5 border-b border-ink-100 bg-ink-50">
            <button type="button" @click="editor.chain().focus().toggleBold().run()" :class="btnClass(editor.isActive('bold'))" title="Bold">
                <strong>B</strong>
            </button>
            <button type="button" @click="editor.chain().focus().toggleItalic().run()" :class="btnClass(editor.isActive('italic'))" title="Italic">
                <em>I</em>
            </button>
            <button type="button" @click="editor.chain().focus().toggleStrike().run()" :class="btnClass(editor.isActive('strike'))" title="Strikethrough">
                <s>S</s>
            </button>
            <div class="w-px h-6 bg-ink-200 mx-1"></div>
            <button type="button" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()" :class="btnClass(editor.isActive('heading', { level: 2 }))" title="Heading 2">H2</button>
            <button type="button" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()" :class="btnClass(editor.isActive('heading', { level: 3 }))" title="Heading 3">H3</button>
            <button type="button" @click="editor.chain().focus().setParagraph().run()" :class="btnClass(editor.isActive('paragraph'))" title="Paragraph">P</button>
            <div class="w-px h-6 bg-ink-200 mx-1"></div>
            <button type="button" @click="editor.chain().focus().toggleBulletList().run()" :class="btnClass(editor.isActive('bulletList'))" title="Bullet list">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
            </button>
            <button type="button" @click="editor.chain().focus().toggleOrderedList().run()" :class="btnClass(editor.isActive('orderedList'))" title="Numbered list">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M8 6h13M8 12h13M8 18h13M3 6v4M3 14h3M3 18h3"/></svg>
            </button>
            <button type="button" @click="editor.chain().focus().toggleBlockquote().run()" :class="btnClass(editor.isActive('blockquote'))" title="Quote">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/></svg>
            </button>
            <div class="w-px h-6 bg-ink-200 mx-1"></div>
            <button type="button" @click="setLink" :class="btnClass(editor.isActive('link'))" title="Link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14a5 5 0 007.07 0l3.54-3.54a5 5 0 10-7.07-7.07L12 4.93M14 10a5 5 0 00-7.07 0L3.4 13.54a5 5 0 107.07 7.07L12 19.07"/></svg>
            </button>
            <button type="button" @click="addImage" :class="btnClass(false)" title="Insert image from URL">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4 4 4 3-3 5 5M4 4h16v16H4V4zm4 6a2 2 0 100-4 2 2 0 000 4z"/></svg>
            </button>
            <div class="w-px h-6 bg-ink-200 mx-1"></div>
            <button type="button" @click="editor.chain().focus().undo().run()" :class="btnClass(false)" title="Undo">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l-4-4m0 0l4-4m-4 4h10a5 5 0 015 5v2"/></svg>
            </button>
            <button type="button" @click="editor.chain().focus().redo().run()" :class="btnClass(false)" title="Redo">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 14l4-4m0 0l-4-4m4 4H9a5 5 0 00-5 5v2"/></svg>
            </button>
        </div>

        <EditorContent :editor="editor" />
    </div>
</template>
