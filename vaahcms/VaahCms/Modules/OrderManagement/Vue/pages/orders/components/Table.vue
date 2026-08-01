<script setup>
import { vaah } from '@/vaahvue/pinia/vaah'
import { useorderStore } from '@/stores/store-orders'

const store = useorderStore();
const useVaah = vaah();

const getStatusSeverity = (status) => {
    switch (status) {
        case 'confirmed': return 'success';
        case 'cancelled': return 'danger';
        case 'pending': return 'warning';
        default: return 'secondary';
    }
};
</script>
<template>

    <div v-if="store?.list">
        <!--table-->
        <DataTable :value="store.list.data"
                   dataKey="id"
                   :rowClass="store.setRowClass"
                   class="p-datatable-sm p-datatable-hoverable-rows"
                   :nullSortOrder="-1"
                   v-model="store.action.items"
                   stripedRows
                   responsiveLayout="scroll">

            <Column selectionMode="multiple"
                    v-if="store.isListView()"
                    headerStyle="width: 3em">
            </Column>

            <Column field="id" header="ID" :style="{width: '80px'}" :sortable="true">
            </Column>

            <Column field="order_number" header="Order Number"
                    class="overflow-wrap-anywhere"
                    :sortable="true">

                <template #body="prop">
                    <Badge v-if="prop.data.deleted_at"
                           value="Trashed"
                           severity="danger"></Badge>
                    {{prop.data.order_number}}
                </template>

            </Column>

            <Column field="customer" header="Customer"
                    class="overflow-wrap-anywhere"
                    :sortable="true">

                <template #body="prop">
                    {{ prop.data.customer?.name || 'N/A' }}
                </template>

            </Column>

            <Column field="status" header="Status"
                    class="overflow-wrap-anywhere"
                    :sortable="true"
                    style="width: 130px;">

                <template #body="prop">
                    <Badge :severity="getStatusSeverity(prop.data.status)"
                           :value="prop.data.status?.toUpperCase()"></Badge>
                </template>

            </Column>

            <Column field="total" header="Total"
                    :sortable="true"
                    style="width: 120px;">

                <template #body="prop">
                    {{ parseFloat(prop.data.total || 0).toFixed(2) }}
                </template>

            </Column>

            <Column field="updated_at" header="Updated"
                    v-if="store.isListView() && !store.isMobile"
                    style="width:150px;"
                    :sortable="true">

                <template #body="prop">
                    {{useVaah.toLocalTimeShortFormat(prop.data.updated_at)}}
                </template>

            </Column>

            <Column field="actions" style="width:180px;"
                    :style="{width: store.getActionWidth() }"
                    :header="store.getActionLabel()">

                <template #body="prop">
                    <div class="p-inputgroup ">

                        <Button class="p-button-tiny p-button-text"
                                data-testid="orders-table-to-view"
                                v-tooltip.top="'View'"
                                @click="store.toView(prop.data)"
                                icon="pi pi-eye" />

                        <Button class="p-button-tiny p-button-text"
                                data-testid="orders-table-to-edit"
                                v-tooltip.top="'Update'"
                                @click="store.toEdit(prop.data)"
                                icon="pi pi-pencil" />

                        <Button class="p-button-tiny p-button-primary p-button-text"
                                data-testid="orders-table-action-confirm"
                                v-if="store.isListView() && prop.data.status === 'pending' && !prop.data.deleted_at && !store.isMobile"
                                @click="store.itemAction('confirm', prop.data)"
                                v-tooltip.top="'Confirm Order'"
                                icon="pi pi-check-circle" />

                        <Button class="p-button-tiny p-button-danger p-button-text"
                                data-testid="orders-table-action-trash"
                                v-if="store.isListView() && !prop.data.deleted_at && !store.isMobile"
                                @click="store.itemAction('trash', prop.data)"
                                v-tooltip.top="'Trash'"
                                icon="pi pi-trash" />


                        <Button class="p-button-tiny p-button-success p-button-text"
                                data-testid="orders-table-action-restore"
                                v-if="store.isListView() && prop.data.deleted_at && !store.isMobile"
                                @click="store.itemAction('restore', prop.data)"
                                v-tooltip.top="'Restore'"
                                icon="pi pi-replay" />


                    </div>

                </template>


            </Column>

            <template #empty>
                <div class="text-center py-3">
                    No records found.
                </div>
            </template>

        </DataTable>
        <!--/table-->

        <!--paginator-->
        <Paginator v-if="store.query.rows"
                   v-model="store.query.rows"
                   :totalRecords="store.list.total"
                   :first="((store.query.page??1)-1)*store.query.rows"
                   @page="store.paginate($event)"
                   :rowsPerPageOptions="store.rows_per_page"
                   class="bg-white-alpha-0 pt-2">
        </Paginator>
        <!--/paginator-->


    </div>

</template>