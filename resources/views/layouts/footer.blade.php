    </main>

    <footer class="mt-auto bg-white border-t border-slate-200">
        <div class="px-6 py-4 flex flex-col lg:flex-row items-center justify-between gap-2 text-center lg:text-left">
            <div>
                <p class="text-sm font-semibold text-slate-700">
                    Made by Shreya Dahal and Apekshya Shrestha
                </p>
                <p class="mt-0.5 text-xs text-slate-500">
                    B.Sc.CSIT 7th Semester Students · 2026
                </p>
            </div>
            <span class="text-xs text-slate-500">
                Admin:
                <span class="font-semibold text-slate-700">
                    {{ auth('admin')->user()->username ?? 'Admin' }}
                </span>
            </span>
        </div>
    </footer>

</div>
</div>

</body>
</html>
