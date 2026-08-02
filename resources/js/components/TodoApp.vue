<template>
    <h1>Hi Todo</h1>
    <div>
        <TodoForm :task="task" :editIndex="editIndex" @save="showTask" @update-task="task =$event"></TodoForm>
        <TodoList :tasks="tasks" @edit="editTodo" @delete="deleteTodo"></TodoList>
    </div>
</template>

<script>
import axios from 'axios';
import TodoForm from './TodoForm.vue';
import TodoList from './TodoList.vue';
export default {
    components:{
    TodoForm,TodoList
},
    data(){
        return {
            task: '',
            tasks:[],
            editIndex :null
    }
    },
    async mounted(){
        await this.getTodos()
    },
    methods:{
        async getTodos(){
          const response =  await axios.get('api/todos')
          this.tasks = response.data
          console.log(this.tasks)
        },
       async showTask(){
            if(this.editIndex != null){
              await axios.put(`api/todos/${this.editIndex}`, {title:this.task})
              this.editIndex = null;
              await this.getTodos()
            }
            else{
          
                //this.tasks.push(this.task)
            await axios.post('api/todos', {title:this.task})
                this.task =""
                await this.getTodos()
            }
        },
        async deleteTodo(todo){
            await axios.delete(`api/todos/${todo.id}`)
            await this.getTodos()
        },
        editTodo(todo){
            
            this.task=todo.title
            this.editIndex = todo.id;
        }

    }
}
</script>