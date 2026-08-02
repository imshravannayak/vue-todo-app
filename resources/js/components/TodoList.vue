<template>
            <li v-for="(todo,index) in tasks" v-bind:key="index">
            {{ todo.title }}
            <button @click="$emit('edit',todo)">edit</button>
            <button @click="$emit('delete',todo)">Delete</button>
        </li>
    </template>
    <script>
    export default {
        props:['tasks'],
        name: 'TodoList',
        emits:['edit','delete']
    }
</script>