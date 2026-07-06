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
    { title: 'Social Media Dashboard', href: crypto().url },
];

usePoll(30000, { only: ['recentActivity'] });
</script>

<template>
    <Head title="Social Media" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4">
            <div class="min-h-screen bg-slate-950 text-slate-200 p-6 font-mono">
                <header class="flex justify-between items-center border-b border-white/10 pb-4 mb-8">
                <h1 class="text-xl tracking-[0.2em] font-bold">b79e // SOCIAL_TERMINAL_v2.1</h1>
                <div class="flex gap-4 text-[10px]">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> SYSTEM_ONLINE</span>
                    <span class="text-slate-500">MAY_2026_LOG</span>
                </div>
                </header>

                <div class="grid grid-cols-12 gap-4">
                
                <aside class="col-span-3 space-y-4">
                    <div class="bg-slate-900/50 border border-white/5 p-4 rounded-sm backdrop-blur-md">
                    <h2 class="text-[10px] text-slate-500 uppercase tracking-widest mb-4">[Accounts_Connected]</h2>
                    <div v-for="key in ['X', 'FB', 'IG', 'TH']" :key="key" class="flex justify-between items-center mb-2">
                        <span class="text-xs">{{ key }}__ACCESS_KEY</span>
                        <span class="text-[10px] text-emerald-400">ACTIVE</span>
                    </div>
                    </div>
                </aside>

                <main class="col-span-6 bg-slate-900/30 border border-white/5 rounded-sm overflow-hidden">
                    <div class="p-3 border-b border-white/5 bg-white/5 flex justify-between items-center">
                    <span class="text-[10px] tracking-tighter uppercase">[Unified_Live_Feed]</span>
                    <button class="text-[10px] hover:text-cyan-400 opacity-50 transition">REFRESH_STREAM</button>
                    </div>
                    
                    <div class="divide-y divide-white/5 h-[600px] overflow-y-auto custom-scrollbar">
                    <div v-for="post in posts" :key="post.id" class="p-6 hover:bg-white/[0.02] transition-all group">
                        <div class="flex items-start justify-between">
                        <div class="flex gap-4">
                            <div :class="getPlatformColor(post.platform)" class="w-1 h-12 mt-1 shadow-[0_0_8px_rgba(34,211,238,0.5)]"></div>
                            <div>
                            <div class="text-[10px] text-slate-500 flex items-center gap-2 mb-1">
                                <span class="text-slate-300 uppercase font-bold">{{ post.user }}</span>
                                <span>//</span>
                                <span>{{ post.timestamp }}</span>
                            </div>
                            <p class="text-sm leading-relaxed group-hover:text-white transition">{{ post.body }}</p>
                            </div>
                        </div>
                        <component :is="post.platformIcon" class="w-4 h-4 opacity-20 group-hover:opacity-100 transition" />
                        </div>
                    </div>
                    </div>
                </main>

                <aside class="col-span-3 bg-slate-900/50 border border-white/5 p-4 rounded-sm">
                    <h2 class="text-[10px] text-slate-500 uppercase tracking-widest mb-4">[Engagement_Metrics]</h2>
                    <div class="space-y-6">
                    <div v-for="i in 3" :key="i">
                        <div class="flex justify-between text-[10px] mb-1">
                        <span>METRIC_0{{i}}</span>
                        <span class="text-cyan-400">88%</span>
                        </div>
                        <div class="h-[2px] bg-white/5 w-full">
                        <div class="h-full bg-cyan-500 shadow-[0_0_10px_#06b6d4]" style="width: 88%"></div>
                        </div>
                    </div>
                    </div>
                </aside>

                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }
</style>
