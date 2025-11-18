<template>
    <div class="runnaway-container">
        <div
            @mouseover="sneakerCheck"
            @mouseleave="sneakerCheck"
            @click="cashOut"
            class="cashout"
            :style="{'top':sneakPosition.y+'px', 'left':sneakPosition.x+'px'}"
        >
            <button
                :class="{'disabled': disabled}"
                :disabled="disabled"
                type="button"
            >
                CASH OUT
            </button>
        </div>
    </div>
</template>

<script>
    import axios from 'axios';

    export default {
        name: "runnaway",
        data() {
            return {
                sneakPosition: {x: 100, y: 100},
                sneak: false,
                disabled: false,
            }
        },
        methods: {
            shouldMove() {
                return Math.floor(Math.random() * 2) === 1; //50% chance to move
            },
            shouldDisable() {
                return Math.floor(Math.random() * 10) <= 4; //40% chance to disable
            },
            sneakerCheck() {
                let shouldMove = this.shouldMove();

                if (shouldMove) {
                    this.moveRandomly()
                }

                this.disabled = this.shouldDisable();
            },
            moveRandomly() {
                this.sneakPosition.x = Math.floor(Math.random() * 400);
                this.sneakPosition.y = Math.floor(Math.random() * 475);
            },
            cashOut() {
                axios.get('/cashout', {withCredentials: true})
                    .then(function (response) {
                        if (response.data.success !== undefined) {
                            window.location.href = '/'
                        }
                    });
            }
        }
    }
</script>

<style scoped>
    .cashout {
        height: 25px;
        width: 100px;
        position: relative;
    }

    .disabled {
        color: gray;
    }

    .runnaway-container {
        width: 500px;
        height: 500px;
    }
</style>
