<template>
    <div>
        <input :value="task" @input="$emit('update-task',$event.target.value)" @keypress.enter="$emit('save')" placeholder="Add task">
        <button @click="$emit('save')">{{editIndex? 'update': 'Add'}}</button>
    </div>
</template>
<script>
 export default {
    props:['task','editIndex'],
    name: 'TodoForm',
    emits:['save']
 }
</script>