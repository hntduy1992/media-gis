<template>
    <v-container fluid class="fill-height d-flex flex-column justify-space-between login-bg pa-6">
        <div class="bg-overlay"></div>

        <v-row align="center" justify="center" class="flex-grow-1 w-100" no-gutters>
            <v-col cols="12" sm="8" md="5" lg="4" xl="3">

                <v-card class="login-card pa-8 rounded-xl" elevation="12">

                    <v-card-item class="text-center mb-6 pa-0">
                        <v-avatar color="primary-lighten-5" size="64" class="mb-3">
                            <v-icon icon="mdi-shield-account" color="primary" size="32"></v-icon>
                        </v-avatar>
                        <v-card-title class="text-h5 font-weight-bold tracking-wide text-grey-darken-4">
                            ĐĂNG NHẬP HỆ THỐNG
                        </v-card-title>
                        <v-card-subtitle class="text-caption mt-1 text-grey-medium">
                            Vui lòng nhập tài khoản để tiếp tục tác vụ
                        </v-card-subtitle>
                    </v-card-item>

                    <v-form ref="loginForm" v-model="isFormValid" @submit.prevent="handleLogin">

                        <span class="text-subtitle-2 font-weight-medium text-grey-darken-2 d-block mb-1">Tên đăng
                            nhập</span>
                        <v-text-field v-model="credentials.username" placeholder="Nhập username..."
                            prepend-inner-icon="mdi-account-outline" variant="outlined" density="comfortable"
                            color="primary" class="mb-3" flat
                            :error-messages="credentials.errors.username"></v-text-field>

                        <span class="text-subtitle-2 font-weight-medium text-grey-darken-2 d-block mb-1">Mật khẩu</span>
                        <v-text-field v-model="credentials.password" :type="showPassword ? 'text' : 'password'"
                            placeholder="Nhập mật khẩu..." prepend-inner-icon="mdi-lock-outline"
                            :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                            @click:append-inner="showPassword = !showPassword" variant="outlined" density="comfortable"
                            color="primary" class="mb-6" flat
                            :error-messages="credentials.errors.password"></v-text-field>

                        <v-btn :disabled="!isFormValid" :loading="isLoading" color="primary" size="large" type="submit"
                            block rounded="lg" elevation="2" class="text-none font-weight-bold py-3">
                            Xác thực đăng nhập
                        </v-btn>
                    </v-form>

                </v-card>
            </v-col>
        </v-row>

        <footer class="w-100 text-center py-4 copyright-footer">
            <p class="text-body-2 font-weight-light text-white text-drop-shadow mb-1">
                &copy; {{ currentYear }} Toàn bộ bản quyền thuộc về
            </p>
            <p class="text-body-2 font-weight-medium text-white text-drop-shadow text-uppercase tracking-wider">
                Trung tâm Cung ứng dịch vụ công Phường Sa Đéc
            </p>
        </footer>

    </v-container>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref, reactive, computed } from 'vue'

const loginForm = ref(null)
const isFormValid = ref(false)
const isLoading = ref(false)
const showPassword = ref(false)
const imageName = ref('blue-curve-abstract-background-with-design-space.jpg')
const currentYear = computed(() => new Date().getFullYear())

const credentials = useForm({
    username: '',
    password: ''
})


const handleLogin = async () => {
    if (!isFormValid.value) return
    isLoading.value = true
    try {
        credentials.post('/auth/login', {
            onSuccess: (res) => {
                console.log(res.data);
            },
            onError: (err) => {
                console.error(err);
            },
            onFinish: () => {
                credentials.password = ''
            }
        })
    } catch (error) {
        console.error(error)
    } finally {
        isLoading.value = false
    }
}
</script>

<style scoped>
/* Lấy hình ảnh Abstract tối giản từ Unsplash làm nền gốc */
.login-bg {
    background-image: url('/assets/login_background.jpg');
    background-size: cover;
    background-position: center;
    position: relative;
    z-index: 1;
}

/* Lớp phủ mờ giúp Form và Footer chữ trắng nổi bật, tăng tương phản UI */
.bg-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.45);
    /* Tone màu Slate hiện đại */
    backdrop-filter: blur(3px);
    z-index: -1;
}

/* Thiết kế Card theo chuẩn UI hiện đại (Trắng tinh khiết, đổ bóng mịn) */
.login-card {
    background: rgba(255, 255, 255, 0.95) !important;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Hiệu ứng bóng đổ chữ cho footer trên nền ảnh */
.text-drop-shadow {
    text-shadow: 0px 2px 4px rgba(0, 0, 0, 0.5);
}

.tracking-wide {
    letter-spacing: 0.5px !important;
}

.tracking-wider {
    letter-spacing: 1px !important;
}
</style>