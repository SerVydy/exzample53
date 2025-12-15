<x-layout title="Login">
    <x-ui.section title="Login">
        <form action="{{ route('login.login') }}" method="POST" class="grid container m-auto border w-full md:w-2/3 lg:w-1/3 p-6">
            @csrf
            <x-form.div>
                <x-form.input name="email" type="email" placeholder="example@server.com"/>
            </x-form.div>
            <x-form.div>
                <x-form.input name="password" type="password" placeholder="min 4 sumbols"/>
            </x-form.div>
            <x-form.button>Login</x-form.button>
        </form>
    </x-ui.section>
</x-layout>
