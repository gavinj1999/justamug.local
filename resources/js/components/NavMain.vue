<script setup lang="ts">
import { SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { Link } from '@inertiajs/vue3';
import { type NavItem } from '@/types';

defineProps<{
  items: NavItem[];
}>();
</script>

<template>
  <SidebarMenu>
    <SidebarMenuItem v-for="item in items" :key="item.href">
      <SidebarMenuButton as-child>
        <Link :href="item.href" class="flex items-center gap-2 text-gray-900 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700">
          <component :is="item.icon" v-if="item.icon" class="h-5 w-5" />
          <span>{{ item.title }}</span>
        </Link>
      </SidebarMenuButton>
    </SidebarMenuItem>
  </SidebarMenu>
</template>
