<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import TextAreaInput from "@/Components/TextAreaInput.vue";

const titleInput = ref(null);
const textInput = ref(null);

const form = useForm({
    title: '',
    text: '',
});

const createPost = () => {
    form.post(route('post.create'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
          if (form.errors.title) {
            form.reset('title');
            titleInput.value.focus();
          }
          if (form.errors.text) {
            form.reset('text');
            textInput.value.focus();
          }
        },
    });
};
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">Create Post</h2>


        </header>

        <form @submit.prevent="createPost" class="mt-6 space-y-6">
            <div>
                <InputLabel for="title" value="Title" />

                <TextInput
                    id="title"
                    ref="titleInput"
                    v-model="form.title"
                    type="text"
                    class="mt-1 block w-full"
                />

                <InputError :message="form.errors.title" class="mt-2" />
            </div>

            <div>
                <InputLabel for="text" value="Text" />

                <TextAreaInput
                    id="text"
                    ref="textInput"
                    v-model="form.text"
                    type="text"
                    class="mt-1 block w-full"
                    autocomplete="text"
                />

                <InputError :message="form.errors.text" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Save</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">Saved.</p>
                </Transition>
            </div>
        </form>
    </section>
</template>
