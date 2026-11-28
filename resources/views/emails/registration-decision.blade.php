<!DOCTYPE html>
<html lang="en">
<body style="margin:0; padding:24px; background:#ECF1F3; font-family: Arial, sans-serif; color:#022127;">
  <div style="max-width:480px; margin:0 auto; background:#fff; border-radius:12px; padding:28px;">
    @if ($approved)
      <h2 style="margin:0 0 12px; font-size:20px;">Your account is approved</h2>
      <p style="font-size:14px; line-height:1.5;">Hi {{ $name }},</p>
      <p style="font-size:14px; line-height:1.5;">
        {{ config('pabarang.barangay_name', 'Barangay Alejal') }} checked your details and ID, and your Tugon account is ready.
        You can now log in to request documents and follow your reports.
      </p>
      @if ($residentNo)
        <p style="font-size:14px; line-height:1.5;">Your Resident ID: <strong>{{ $residentNo }}</strong></p>
      @endif
      <p style="text-align:center; margin:24px 0;">
        <a href="{{ url('/login') }}" style="background:#006E7F; color:#fff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px; display:inline-block;">Log in</a>
      </p>
    @else
      <h2 style="margin:0 0 12px; font-size:20px;">Your registration was not approved</h2>
      <p style="font-size:14px; line-height:1.5;">Hi {{ $name }},</p>
      <p style="font-size:14px; line-height:1.5;">
        {{ config('pabarang.barangay_name', 'Barangay Alejal') }} reviewed your Tugon registration and could not approve it.
      </p>
      @if ($reason)
        <p style="font-size:14px; line-height:1.5; background:#F6F1E7; border-radius:8px; padding:12px 14px;">
          <strong>Reason:</strong> {{ $reason }}
        </p>
      @endif
      <p style="font-size:14px; line-height:1.5;">
        Please visit the barangay hall with a valid ID so an official can help you.
      </p>
    @endif
    <p style="font-size:12px; color:#6A7476; line-height:1.5;">
      You get this email because this address was used to register on Tugon.
    </p>
  </div>
</body>
</html>
