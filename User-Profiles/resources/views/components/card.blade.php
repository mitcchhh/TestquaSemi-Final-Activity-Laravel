<style>
    body{
        background-color: #FFF394;
    }
</style>    
<div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin: 15px 0;">
    <div style="font-weight: bold; margin-bottom: 10px;">
        {{ $header ?? 'No Title' }}
    </div>

    <div>
        {{ $slot }}
    </div>

    @isset($footer)
        <div style="margin-top: 10px; font-size: 12px; color: gray;">
            {{ $footer }}
        </div>
    @endisset
</div>
