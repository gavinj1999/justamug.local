<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { BookOpen, Folder, ChevronDown } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import * as LucideIcons from 'lucide-vue-next';
import { useMenuStore } from '@/composables/useMenuStore';
import { ref } from 'vue';

// Use the menu store for reactive sidebarMenu
const { sidebarMenu } = useMenuStore();

// Debugging log
console.log('AppSidebar sidebarMenu:', sidebarMenu?.value);

// Map menu items to NavItem format, including children
const mapMenuItems = (items: MenuType['menu_items']): NavItem[] => {
  return items.map(item => ({
    title: item.name,
    href: item.url,
    icon: item.icon ? LucideIcons[item.icon as keyof typeof LucideIcons] : undefined,
    children: item.children ? mapMenuItems(item.children) : undefined,
  }));
};

const mainNavItems: NavItem[] = sidebarMenu?.value?.menu_items?.length
  ? mapMenuItems(sidebarMenu.value.menu_items)
  : [];

// Debugging log
console.log('AppSidebar mainNavItems:', mainNavItems);

// Static footer items
const footerNavItems: NavItem[] = [
  {
    title: 'Github Repo',
    href: 'https://github.com/laravel/vue-starter-kit',
    icon: Folder,
  },
  {
    title: 'Documentation',
    href: 'https://laravel.com/docs/starter-kits#vue',
    icon: BookOpen,
  },
];

// Track open state for submenus
const openMenus = ref<Record<string, boolean>>({});
</script>

<template>
  <Sidebar collapsible="icon" variant="inset" class="bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700">
    <SidebarHeader>
      <SidebarMenu>
        <SidebarMenuItem>
          <SidebarMenuButton size="lg" as-child>
            <Link :href="route('dashboard')">
              <AppLogo />
            </Link>
          </SidebarMenuButton>
        </SidebarMenuItem>
      </SidebarMenu>
    </SidebarHeader>

    <SidebarContent>
      <SidebarMenu>
        <SidebarMenuItem v-for="item in mainNavItems" :key="item.href">
          <SidebarMenuButton as-child class="flex items-center gap-2">
            <div class="flex items-center gap-2 w-full">
              <Link :href="item.href" class="flex items-center gap-2 text-gray-900 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700">
                <component :is="item.icon" v-if="item.icon" class="h-5 w-5" />
                <span>{{ item.title }}</span>
              </Link>
              <ChevronDown
                v-if="item.children?.length"
                class="ml-auto h-5 w-5 cursor-pointer"
                :class="{ 'rotate-180': openMenus[item.href] }"
                @click="openMenus[item.href] = !openMenus[item.href]"
              />
            </div>
          </SidebarMenuButton>
          <SidebarMenu v-if="item.children?.length && openMenus[item.href]" class="ml-4">
            <SidebarMenuItem v-for="child in item.children" :key="child.href">
              <SidebarMenuButton as-child>
                <Link :href="child.href" class="flex items-center gap-2 text-gray-900 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700">
                  <component :is="child.icon" v-if="child.icon" class="h-5 w-5" />
                  <span>{{ child.title }}</span>
                </Link>
              </SidebarMenuButton>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarMenuItem>
        <SidebarMenuItem v-if="!mainNavItems.length">
          <span class="text-gray-500 dark:text-gray-400">No menu items available</span>
        </SidebarMenuItem>
      </SidebarMenu>
    </SidebarContent>

    <SidebarFooter>
      <NavFooter :items="footerNavItems" />
      <NavUser />
    </SidebarFooter>
  </Sidebar>
  <slot />
</template>
