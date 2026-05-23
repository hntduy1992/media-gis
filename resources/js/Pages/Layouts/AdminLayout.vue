<template>
    <v-app id="inspire">
        <v-navigation-drawer v-model="drawer">
            <AdminMenu :links="authorizedMenu.value"></AdminMenu>
        </v-navigation-drawer>

        <v-app-bar>
            <v-app-bar-nav-icon @click="drawer = !drawer"></v-app-bar-nav-icon>

            <v-app-bar-title>Application</v-app-bar-title>

            <v-spacer />
            {{ user.username }}
            {{ roles }}
            {{ permissions }}
            <VBtn color="red" prepend-icon="mdi-logout" ref="btnLogout">
                Logout
            </VBtn>
        </v-app-bar>

        <v-main>
            {{authorizedMenu }}
            <slot></slot>
        </v-main>
        <v-dialog :activator="btnLogout" max-width="340">
            <template v-slot:default="{ isActive }">
                <v-card>
                    <VCardTitle class="bg-error text-center">HỆ THỐNG</VCardTitle>
                    <VCardText class="pa-1">
                        <p class="pa-2">Bạn đang đăng xuất khỏi hệ thống?</p>
                        <div class="w-100 d-flex">
                            <div class="w-50 pr-1">
                                <v-btn class="w-100" text="Đồng ý" color="error" @click="logout"></v-btn>
                            </div>
                            <div class="w-50 pl-1">
                                <v-btn class="w-100" text="Hủy" @click="isActive.value = false"></v-btn>
                            </div>
                        </div>
                    </VCardText>

                </v-card>
            </template>
        </v-dialog>
    </v-app>
</template>

<script setup>
import { computed, ref } from 'vue'
import AdminMenu from './Menu/AdminMenu.vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage()
const user = computed(() => page.props.auth.user)
const roles = computed(() => page.props.auth.roles||[])
const permissions = computed(() => page.props.auth.permissions||[])
const menus = computed(()=>page.props.menus||[])
const authorizedMenu = computed(() => {
    if (permissions.value.includes('full_access')) {
        return menus;
    }
    
    return menus.value.filter(x=>permissions.value.includes(x.permission));
});


const drawer = ref(null)
const btnLogout = ref(null)
</script>

<style lang="scss" scoped></style>