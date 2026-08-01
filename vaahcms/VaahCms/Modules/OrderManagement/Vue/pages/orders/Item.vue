<script setup>
import {onMounted, ref, watch} from "vue";
import {useRoute} from 'vue-router';

import { useRootStore } from '@/stores/root'
import { useorderStore } from '@/stores/store-orders'

import VhViewRow from '../../vaahvue/components/VhViewRow.vue';

const root = useRootStore();
const store = useorderStore();
const route = useRoute();

onMounted(async () => {

    /**
     * If record id is not set in url then
     * redirect user to list view
     */
    if(route.params && !route.params.id)
    {
        store.toList();
        return false;
    }

    /**
     * Fetch the record from the database
     */
    if(!store.item || Object.keys(store.item).length < 1)
    {
        await store.getItem(route.params.id);
    }

});

//--------toggle item menu
const item_menu_state = ref();
const toggleItemMenu = (event) => {
    item_menu_state.value.toggle(event);
};
//--------/toggle item menu

</script>

<template>
    <Panel :pt="root.panel_pt" v-if="store && store.item">

        <template class="p-1" #header>
            <div class="p-panel-title w-7 white-space-nowrap overflow-hidden text-overflow-ellipsis">
                #{{store.item.id}}
            </div>
        </template>

        <template #icons>
            <div class="p-inputgroup">
                <Button label="Edit"
                        class="p-button-sm"
                        @click="store.toEdit(store.item)"
                        data-testid="orders-item-to-edit"
                        icon="pi pi-save"/>

                <!--item_menu-->
                <Button type="button"
                        class="p-button-sm"
                        @click="toggleItemMenu"
                        data-testid="orders-item-menu"
                        icon="pi pi-angle-down"
                        aria-haspopup="true"/>

                <Menu ref="item_menu_state"
                      :model="store.item_menu_list"
                      :popup="true" />
                <!--/item_menu-->

                <Button class="p-button-primary p-button-sm"
                        icon="pi pi-times"
                        data-testid="orders-item-to-list"
                        @click="store.toList()"/>
            </div>
        </template>

        <div class="mt-2" v-if="store.item">

            <Message severity="error"
                     class="p-container-message"
                     :closable="false"
                     icon="pi pi-trash"
                     v-if="store.item.deleted_at">

                <div class="flex align-items-center justify-content-between">
                    <div class="">
                        Deleted {{store.item.deleted_at}}
                    </div>
                    <div class="ml-3">
                        <Button label="Restore"
                                class="p-button-sm"
                                data-testid="orders-item-restore"
                                @click="store.itemAction('restore')">
                        </Button>
                    </div>
                </div>
            </Message>

            <!-- Order Items -->
            <div v-if="store.item.items && store.item.items.length > 0" class="mt-4">
                <div class="mb-3 text-700">Order Items</div>
                <div class="p-datatable p-component">
                    <table class="p-datatable-table">
                        <thead>
                            <tr>
                                <th style="width: 1%">Product</th>
                                <th style="width: 15%" class="text-right">Quantity</th>
                                <th style="width: 20%" class="text-right">Unit Price</th>
                                <th style="width: 20%" class="text-right">Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in store.item.items" :key="item.id || item.uuid">
                                <td>{{ item.product?.name || 'N/A' }}</td>
                                <td class="text-right">{{ item.quantity }}</td>
                                <td class="text-right">{{ parseFloat(item.unit_price).toFixed(2) }}</td>
                                <td class="text-right font-bold">{{ parseFloat(item.total_price).toFixed(2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order Total -->
            <div v-if="store.item.total !== undefined && store.item.total !== null" class="mt-4 p-4 surface-50 border-1 border-300 border-round">
                <div class="flex justify-content-between align-items-center">
                    <span class="font-bold text-xl text-700">Order Total:</span>
                    <span class="font-bold text-2xl text-primary">{{ parseFloat(store.item.total).toFixed(2) }}</span>
                </div>
            </div>

            <div class="p-datatable p-component p-datatable-responsive-scroll p-datatable-striped p-datatable-sm mt-4">
                <table class="p-datatable-table overflow-wrap-anywhere">
                    <tbody class="p-datatable-tbody">
                        <template v-for="(value, column) in store.item ">

                            <template v-if="column === 'created_by' || column === 'updated_by'
                            || column === 'deleted_by' || column === 'items'">
                            </template>

                            <template v-else-if="column === 'id' || column === 'uuid'">
                                <VhViewRow :label="column"
                                           :value="value"
                                           :can_copy="true"
                                />
                            </template>

                            <template v-else-if="(column === 'created_by_user' || column === 'updated_by_user'
                            || column === 'deleted_by_user') && (typeof value === 'object' && value !== null)">
                                <VhViewRow :label="column"
                                           :value="value"
                                           type="user"
                                />
                            </template>

                            <template v-else-if="column === 'customer' && (typeof value === 'object' && value !== null)">
                                <VhViewRow :label="column"
                                           :value="value"
                                           type="user"
                                />
                            </template>

                            <template v-else-if="column === 'status'">
                                <VhViewRow :label="column"
                                           :value="value"
                                           type="status"
                                />
                            </template>

                            <template v-else-if="column === 'is_active'">
                                <VhViewRow :label="column"
                                           :value="value"
                                           type="yes-no"
                                />
                            </template>

                            <template v-else>
                                <VhViewRow :label="column"
                                           :value="value"
                                />
                            </template>

                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </Panel>
</template>
