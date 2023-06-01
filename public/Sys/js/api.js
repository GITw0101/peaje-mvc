class api_1 {
    async conciliacion_1(dataUrl) {
        try {
            const data = await fetch('conciliacion/filtro_1?' + dataUrl);
            const response = await data.json()
            return response;
        } catch (error) {
            // console.log(error);
            notif('error', 'Error de Conexión');
        }
    }
}