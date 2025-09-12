import { useToast } from 'vue-toastification'

export const useCustomToast = () => {
  const toast = useToast()

  return {
    success(message) {
      toast.success(message, {
        timeout: 3000
      })
    },
    error(message) {
      toast.error(message, {
        timeout: 5000
      })
    },
    info(message) {
      toast.info(message, {
        timeout: 3000
      })
    },
    warning(message) {
      toast.warning(message, {
        timeout: 4000
      })
    }
  }
}