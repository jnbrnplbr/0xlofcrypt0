<script setup lang="ts">
import { Deferred, Head, Link, usePoll } from '@inertiajs/vue3';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { crypto } from '@/wayfinder/routes';
import contacts from '@/wayfinder/routes/contacts';
import type { Inertia } from '@/wayfinder/types';

defineProps<
    Omit<
        Inertia.Pages.Crm.Dashboard,
        'totalContacts' | 'totalOrganizations' | 'recentNotesCount'
    > & {
        totalContacts?: number;
        totalOrganizations?: number;
        recentNotesCount?: number;
    }
>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Crypto Dashboard', href: crypto().url },
];

usePoll(30000, { only: ['recentActivity'] });
</script>

<template>
    <Head title="Crypto" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4">
            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader>
                        <CardTitle class="text-sm font-medium"
                            >Total Contacts</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <Deferred data="totalContacts">
                            <template #fallback>
                                <Skeleton class="h-9 w-20" />
                            </template>
                            <div class="text-3xl font-semibold tracking-tight">
                                test
                            </div>
                        </Deferred>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="text-sm font-medium"
                            >Organizations</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <Deferred data="totalOrganizations">
                            <template #fallback>
                                <Skeleton class="h-9 w-20" />
                            </template>
                            <div class="text-3xl font-semibold tracking-tight">
                               999
                            </div>
                        </Deferred>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="text-sm font-medium"
                            >Notes This Week</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <Deferred data="recentNotesCount">
                            <template #fallback>
                                <Skeleton class="h-9 w-20" />
                            </template>
                            <div class="text-3xl font-semibold tracking-tight">
                                1000
                            </div>
                        </Deferred>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Activity -->
            <Card>
                <CardHeader>
                    <CardTitle>Recent Activity</CardTitle>
                    <CardDescription
                        >Latest notes added across all contacts</CardDescription
                    >
                </CardHeader>
                <CardContent>
                        <h1>Crypto Dashboard Content Here</h1>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
