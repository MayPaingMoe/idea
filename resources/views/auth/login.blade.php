<x-layout>
    <x-form title="Log In" descritpion="Glad to have you back.">
        <form action="/login" method="POST" class="mt-10 space-y-4">
            @csrf


            {{-- <x-form.field name='name' label='Name' type='text' /> --}}
            <x-form.field name='email' label='Email' type='email' />
            <x-form.field name='password' label='Password' type='password' />



            <button type="submit" data-test='login-button' class="btn mt-3 h-10 w-full">Login Account</button>
        </form>
    </x-form>
</x-layout>
