<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import MenuItemManager from '@/components/MenuItemManager.vue';

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Dashboard',
    href: '/dashboard',
  },
];

// Access shared props
const { props } = usePage();
const sidebarMenu = props.sidebarMenu as { id: number; name: string; slug: string; menu_items: { id: number; name: string; url: string; order: number }[] } | null;
</script>

<template>
  <Head title="Dashboard" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto bg-white dark:bg-gray-800">
      <h1 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Dashboard</h1>
      <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <div class="relative aspect-video overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
          <PlaceholderPattern />
        </div>
        <div class="relative aspect-video overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
          <PlaceholderPattern />
        </div>
        <div class="relative aspect-video overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
          <PlaceholderPattern />
        </div>
      </div>

    </div>
  </AppLayout>
</template>
