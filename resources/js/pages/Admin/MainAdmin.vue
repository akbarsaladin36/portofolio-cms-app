<template>
    <div>
        <Sidebar/>
        <router-view></router-view>
    </div>
</template>
<script>
import Sidebar from '../../components/Sidebar.vue';
export default {
    name: 'MainAdmin',
    components: {
        Sidebar
    }
}
</script>