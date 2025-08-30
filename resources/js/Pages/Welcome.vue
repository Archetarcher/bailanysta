<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import NavLink from "@/Components/NavLink.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import DangerButton from "@/Components/DangerButton.vue";
import AddLink from "@/Components/AddLink.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import Dropdown from "@/Components/Dropdown.vue";

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
  posts: {
        type: Array,
        required: true,
    },
});

</script>

<template>
    <Head title="Welcome" />
    <div class="min-h-screen bg-gray-100">
      <nav class="bg-white border-b border-gray-100">
        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between h-16">
            <div class="flex">
              <!-- Logo -->
              <div class="shrink-0 flex items-center">
                <Link :href="route('welcome')">
                  <ApplicationLogo
                      class="block h-9 w-auto fill-current text-gray-800"
                  />
                </Link>
              </div>

              <!-- Navigation Links -->
              <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                <NavLink :href="route('welcome')" :active="route().current('welcome')">
                  Home
                </NavLink>
              </div>
            </div>

            <div v-if="canLogin" class=" sm:top-0 sm:right-0 p-6 text-end">
              <Link
                  v-if="$page.props.auth.user"
                  :href="route('profile.edit')"
                  class="font-semibold mr-2 text-gray-600 hover:text-gray-900 light:text-gray-400 light:hover:text-black focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
              >Profile</Link
              ><Link
                  v-if="$page.props.auth.user"
                  :href="route('logout')"
                  method="post" as="button"
                  class="font-semibold text-red-400 hover:text-gray-900 light:text-gray-400 light:hover:text-black focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
              > Log Out</Link
              >

              <template v-else>
                <Link
                    :href="route('login')"
                    class="font-semibold text-gray-600 hover:text-gray-900 light:text-gray-400 light:hover:text-black focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                >Log in</Link
                >

                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="ms-4 font-semibold text-gray-600 hover:text-gray-900 light:text-gray-400 light:hover:text-black focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                >Register</Link
                >
              </template>
            </div>

          </div>
        </div>

        <!-- Responsive Navigation Menu -->
      </nav>

      <!-- Page Content -->
      <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <AddLink :href="route('post.add')"> + Add Post </AddLink>



          <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg" v-for="post in posts">
            <p class="mt-1 text-sm text-gray-600 text-end">
              {{post.user?.name}}
            </p>
            <h2 class="text-lg font-medium text-gray-900">{{post.title}}</h2>

            <p class="mt-1 text-sm text-gray-600">
             {{post.text}}
            </p>
            <div class="mt-6 flex justify-end">

              <SecondaryButton > Like </SecondaryButton>

              <DangerButton
              class="ml-1"
              >
                Dislike
              </DangerButton>
            </div>
            <p class="mt-1 text-sm text-gray-600">
              {{post.created_at}}
            </p>
          </div>
        </div>
      </div>
    </div>


</template>

<style>
.bg-dots-lighter {
    background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E");
}
@media (prefers-color-scheme: light) {
    .light\:bg-dots-darker {
        background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E");
    }
}
</style>
