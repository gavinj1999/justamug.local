import { ref } from 'vue';
import type { MenuType } from '@/types';

// Singleton ref to ensure shared state
const sidebarMenu = ref<MenuType | null>(null);

export const useMenuStore = () => {
  const setSidebarMenu = (menu: MenuType | null) => {
    console.log('useMenuStore setSidebarMenu:', menu);
    sidebarMenu.value = menu || null;
  };

  return {
    sidebarMenu,
    setSidebarMenu,
  };
};
