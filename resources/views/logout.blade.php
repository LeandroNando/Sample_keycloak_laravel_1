<!DOCTYPE html>
<html>
<head>
    <title>Saindo...</title>
</head>
<body>
<script>
    // Redireciona imediatamente para o logout do Keycloak
    window.location.href = "{{ $keycloakLogoutUrl }}";
</script>
<p>Saindo...</p>
</body>
</html>
