<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, usePage, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Draggable from 'vuedraggable';
import type { MenuType } from '@/types';
import { useMenuStore } from '@/composables/useMenuStore';

// List of available lucide-vue-next icons
const availableIcons = [
  { value: '', label: 'None' },
  { value: 'HomeIcon', label: 'Home' },
  { value: 'MenuIcon', label: 'Menu' },
  { value: 'LayoutGrid', label: 'Dashboard' },
  { value: 'InfoIcon', label: 'Info' },
  { value: 'MailIcon', label: 'Mail' },
  { value: 'ShieldIcon', label: 'Shield' },
  { value: 'FileTextIcon', label: 'File Text' },
  { value: 'SettingsIcon', label: 'Settings' },
  { value: 'UsersIcon', label: 'Users' },
];

const { props } = usePage();
const { sidebarMenu, setSidebarMenu } = useMenuStore();

// Initialize sidebarMenu in the store
setSidebarMenu(props.sidebarMenu as MenuType | null);

// Form for creating a new menu item
const createForm = useForm({
  name: '',
  url: '',
  icon: '',
  parent_id: null as number | null,
  order: 0,
  menu_type_id: sidebarMenu?.id ?? 0,
});

// Form for editing an existing menu item
const editForm = useForm({
  id: null as number | null,
  name: '',
  url: '',
  icon: '',
  parent_id: null as number | null,
  order: 0,
  menu_type_id: sidebarMenu?.id ?? 0,
});

const editingItem = ref(null);
const localSidebarMenu = ref(sidebarMenu);

// Compute parent options for dropdown (exclude current item for edit)
const parentOptions = computed(() => {
  const options = [{ value: null, label: 'None (Top Level)' }];
  if (localSidebarMenu.value?.menu_items) {
    localSidebarMenu.value.menu_items.forEach(item => {
      if (!editingItem.value || item.id !== editingItem.value.id) {
        options.push({ value: item.id, label: item.name });
      }
    });
  }
  return options;
});

const createItem = () => {
  createForm.post(route('menu-items.store'), {
    onSuccess: (page) => {
      createForm.reset();
      setSidebarMenu(page.props.sidebarMenu);
      localSidebarMenu.value = page.props.sidebarMenu;
    },
  });
};

const editItem = (item: MenuType['menu_items'][0]) => {
  editForm.id = item.id;
  editForm.name = item.name;
  editForm.url = item.url;
  editForm.icon = item.icon || '';
  editForm.parent_id = item.parent_id;
  editForm.order = item.order;
  editForm.menu_type_id = sidebarMenu?.id ?? 0;
  editingItem.value = item;
};

const updateItem = () => {
  if (!editForm.id) return;
  editForm.put(route('menu-items.update', editForm.id), {
    onSuccess: (page) => {
      editForm.reset();
      editingItem.value = null;
      setSidebarMenu(page.props.sidebarMenu);
      localSidebarMenu.value = page.props.sidebarMenu;
    },
  });
};

const deleteItem = (id: number) => {
  if (confirm('Are you sure you want to delete this menu item?')) {
    useForm({}).delete(route('menu-items.destroy', id), {
      onSuccess: (page) => {
        setSidebarMenu(page.props.sidebarMenu);
        localSidebarMenu.value = page.props.sidebarMenu;
      },
    });
  }
};

const reorderItems = () => {
  const updateItems = (items: MenuType['menu_items'], parentId: number | null = null) => {
    const reordered: { id: number; order: number; parent_id: number | null }[] = [];
    items.forEach((item, index) => {
      reordered.push({
        id: item.id,
        order: index + 1,
        parent_id: parentId,
      });
      if (item.children) {
        reordered.push(...updateItems(item.children, item.id));
      }
    });
    return reordered;
  };

  const reorderedItems = updateItems(localSidebarMenu.value?.menu_items || []);

  useForm({ items: reorderedItems }).post(route('menu-items.reorder'), {
    onSuccess: (page) => {
      setSidebarMenu(page.props.sidebarMenu);
      localSidebarMenu.value = page.props.sidebarMenu;
    },
  });
};

const breadcrumbs = [
  { title: 'Dashboard', href: '/dashboard' },
  { title: 'Menu Manager', href: '/menumanager' },
];
</script>

<template>
  <Head title="Menu Manager" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
      <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Manage Sidebar Menu Items</h2>
      <div v-if="$page.props.flash.success" class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 mb-4 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <!-- Create Form -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Add New Menu Item</h3>
        <form @submit.prevent="createItem" class="space-y-4">
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Name</label>
            <input
              v-model="createForm.name"
              type="text"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="createForm.errors.name" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ createForm.errors.name }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">URL</label>
            <input
              v-model="createForm.url"
              type="text"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="createForm.errors.url" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ createForm.errors.url }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Icon</label>
            <select
              v-model="createForm.icon"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            >
              <option v-for="icon in availableIcons" :key="icon.value" :value="icon.value">
                {{ icon.label }}
              </option>
            </select>
            <div v-if="createForm.errors.icon" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ createForm.errors.icon }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Parent</label>
            <select
              v-model="createForm.parent_id"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            >
              <option v-for="option in parentOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
            <div v-if="createForm.errors.parent_id" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ createForm.errors.parent_id }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Order</label>
            <input
              v-model.number="createForm.order"
              type="number"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="createForm.errors.order" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ createForm.errors.order }}
            </div>
          </div>
          <button
            type="submit"
            class="bg-blue-600 dark:bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors"
            :disabled="createForm.processing"
          >
            Add Item
          </button>
        </form>
      </div>

      <!-- Menu Items List -->
      <div>
        <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Existing Menu Items (Drag to Reorder or Nest)</h3>
        <Draggable
          v-model="localSidebarMenu.menu_items"
          tag="div"
          item-key="id"
          :group="{ name: 'menu-items', pull: true, put: true }"
          @end="reorderItems"
          handle=".drag-handle"
        >
          <template #item="{ element: item }">
            <div class="ml-4">
              <div class="flex items-center gap-2 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-move">
                <span class="drag-handle text-gray-900 dark:text-gray-100">{{ item.name }}</span>
                <span class="text-gray-600 dark:text-gray-400">({{ item.url }})</span>
                <span class="text-gray-600 dark:text-gray-400">{{ item.icon || 'None' }}</span>
                <span class="text-gray-600 dark:text-gray-400">Order: {{ item.order }}</span>
                <div class="ml-auto">
                  <button
                    @click="editItem(item)"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 mr-2"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteItem(item.id)"
                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                  >
                    Delete
                  </button>
                </div>
              </div>
              <Draggable
                v-if="item.children"
                v-model="item.children"
                tag="div"
                item-key="id"
                :group="{ name: 'menu-items', pull: true, put: true }"
                @end="reorderItems"
                handle=".drag-handle"
              >
                <template #item="{ element: child }">
                  <div class="ml-8">
                    <div class="flex items-center gap-2 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-move">
                      <span class="drag-handle text-gray-900 dark:text-gray-100">{{ child.name }}</span>
                      <span class="text-gray-600 dark:text-gray-400">({{ child.url }})</span>
                      <span class="text-gray-600 dark:text-gray-400">{{ child.icon || 'None' }}</span>
                      <span class="text-gray-600 dark:text-gray-400">Order: {{ child.order }}</span>
                      <div class="ml-auto">
                        <button
                          @click="editItem(child)"
                          class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 mr-2"
                        >
                          Edit
                        </button>
                        <button
                          @click="deleteItem(child.id)"
                          class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                        >
                          Delete
                        </button>
                      </div>
                    </div>
                  </div>
                </template>
              </Draggable>
            </div>
          </template>
        </Draggable>
      </div>

      <!-- Edit Modal (Inline Form) -->
      <div v-if="editingItem" class="mt-6">
        <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Edit Menu Item</h3>
        <form @submit.prevent="updateItem" class="space-y-4">
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Name</label>
            <input
              v-model="editForm.name"
              type="text"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="editForm.errors.name" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ editForm.errors.name }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">URL</label>
            <input
              v-model="editForm.url"
              type="text"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="editForm.errors.url" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ editForm.errors.url }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Icon</label>
            <select
              v-model="editForm.icon"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            >
              <option v-for="icon in availableIcons" :key="icon.value" :value="icon.value">
                {{ icon.label }}
              </option>
            </select>
            <div v-if="editForm.errors.icon" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ editForm.errors.icon }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Parent</label>
            <select
              v-model="editForm.parent_id"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            >
              <option v-for="option in parentOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
            <div v-if="editForm.errors.parent_id" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ editForm.errors.parent_id }}
            </div>
          </div>
          <div>
            <label class="block mb-1 text-gray-700 dark:text-gray-300">Order</label>
            <input
              v-model.number="editForm.order"
              type="number"
              class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
              required
            />
            <div v-if="editForm.errors.order" class="text-red-500 dark:text-red-400 text-sm mt-1">
              {{ editForm.errors.order }}
            </div>
          </div>
          <div class="space-x-2">
            <button
              type="submit"
              class="bg-blue-600 dark:bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors"
              :disabled="editForm.processing"
            >
              Update
            </button>
            <button
              @click="editingItem = null"
              class="bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-gray-100 px-4 py-2 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors"
            >
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>
