<script setup>
import {
    Bold,
    Code,
    Heading2,
    Heading3,
    Italic,
    Link,
    List,
    ListOrdered,
} from '@lucide/vue';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { onBeforeUnmount, ref } from 'vue';
import { Button } from '@/components/ui/button';

const props = defineProps({
    name: { type: String, required: true },
    defaultValue: { type: String, default: '' },
    label: { type: String, default: 'Contenu' },
});

const html = ref(props.defaultValue ?? '');

const editor = useEditor({
    content: props.defaultValue ?? '',
    extensions: [
        StarterKit.configure({
            heading: { levels: [2, 3] },
            strike: false,
            underline: false,
            horizontalRule: false,
            trailingNode: false,
            link: { openOnClick: false, defaultProtocol: 'https' },
        }),
    ],
    editorProps: {
        attributes: {
            role: 'textbox',
            'aria-multiline': 'true',
            'aria-label': props.label,
            class: 'prose prose-sm max-w-none min-h-48 px-4 py-3 focus:outline-none dark:prose-invert font-light text-[#161513]',
        },
    },
    onUpdate: ({ editor }) => {
        html.value = editor.isEmpty ? '' : editor.getHTML();
    },
});

onBeforeUnmount(() => editor.value?.destroy());

function setLink() {
    const previous = editor.value.getAttributes('link').href ?? '';
    const url = window.prompt('Adresse du lien', previous);

    if (url === null) return;
    if (url === '') {
        editor.value.chain().focus().unsetLink().run();
        return;
    }
    editor.value.chain().focus().setLink({ href: url }).run();
}

const buttons = [
    { label: 'Titre 2', icon: Heading2, active: () => editor.value.isActive('heading', { level: 2 }), run: () => editor.value.chain().focus().toggleHeading({ level: 2 }).run() },
    { label: 'Titre 3', icon: Heading3, active: () => editor.value.isActive('heading', { level: 3 }), run: () => editor.value.chain().focus().toggleHeading({ level: 3 }).run() },
    { label: 'Gras', icon: Bold, active: () => editor.value.isActive('bold'), run: () => editor.value.chain().focus().toggleBold().run() },
    { label: 'Italique', icon: Italic, active: () => editor.value.isActive('italic'), run: () => editor.value.chain().focus().toggleItalic().run() },
    { label: 'Liste à puces', icon: List, active: () => editor.value.isActive('bulletList'), run: () => editor.value.chain().focus().toggleBulletList().run() },
    { label: 'Liste numérotée', icon: ListOrdered, active: () => editor.value.isActive('orderedList'), run: () => editor.value.chain().focus().toggleOrderedList().run() },
    { label: 'Lien', icon: Link, active: () => editor.value.isActive('link'), run: setLink },
    { label: 'Bloc de code', icon: Code, active: () => editor.value.isActive('codeBlock'), run: () => editor.value.chain().focus().toggleCodeBlock().run() },
];
</script>

<template>
    <div class="rounded-xl border-2 border-[#161513] overflow-hidden bg-white focus-within:ring-2 focus-within:ring-[#E0A458] shadow-[4px_4px_0px_0px_#161513]">
        <!-- Barre d'outils -->
        <div v-if="editor" class="flex flex-wrap gap-1 border-b-2 border-[#161513] bg-[#FBFCFF] p-2">
            <Button
                v-for="button in buttons"
                :key="button.label"
                type="button"
                variant="ghost"
                size="sm"
                :title="button.label"
                :aria-label="button.label"
                :aria-pressed="button.active()"
                :class="{ 'bg-[#E0A458]/20 border-2 border-[#161513]': button.active(), 'border-2 border-transparent hover:border-[#161513] hover:bg-[#E0A458]/10': !button.active() }"
                @click="button.run"
                class="rounded-lg h-8 w-8 p-0"
            >
                <component :is="button.icon" class="h-4 w-4" />
            </Button>
        </div>

        <!-- Zone de texte -->
        <div class="bg-[#FBFCFF]">
            <EditorContent :editor="editor" />
        </div>

        <!-- Champ caché capté par <Form> -->
        <input type="hidden" :name="name" :value="html" />
    </div>
</template>
