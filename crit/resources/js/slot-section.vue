<template>
    <div>
        <div class="row" v-if="errorMessage!==null">
            <div class="alert-danger">
                {{errorMessage}}
            </div>
        </div>
        <div class="row">
            <div class="alert-danger">
                Credits: {{credits}}
            </div>
        </div>
        <div class="row">
            <div class="col-10">
                <table>
                    <tr class="slot-row">
                        <td :class="{'rotate':spinning[0], 'slot-item':true}">{{vals[0]}}</td>
                        <td :class="{'rotate':spinning[1], 'slot-item':true}">{{vals[1]}}</td>
                        <td :class="{'rotate':spinning[2], 'slot-item':true}">{{vals[2]}}</td>
                    </tr>
                </table>
            </div>
            <div class="col-2">
                <button type="button" @click="spin()">Spin</button>
            </div>
        </div>
    </div>
</template>

<script>
    import axios from 'axios';

    export default {
        name: "slot-section",
        data() {
            return {
                vals: ['C', 'C', 'C'],
                spinning: [false, false, false],
                credits: 0,
                errorMessage: null,
                valsToSymbols: [
                    'C', // cherry (10 credits reward)
                    'L', // lemon (20 credits reward)
                    'O', // orange (30 credits reward)
                    'W',
                ]
            }
        },
        methods: {
            spin() {
                let self = this;
                if (this.credits <= 0) {
                    this.errorMessage = 'No credits remaining';
                    this.credits = 0;
                    return false;
                }
                this.setX();
                this.allSpin();

                axios.get('/spin', {withCredentials: true})
                    .then((response) => {
                        if (response.data.error === undefined) {
                            let valArr = response.data.spin;
                            setTimeout(function () {
                                self.finishSpin(0, valArr[0]);
                                setTimeout(function () {
                                    self.finishSpin(1, valArr[1]);
                                    setTimeout(function () {
                                        self.finishSpin(2, valArr[2]);
                                        self.credits = response.data.credits;
                                    }, 1000)
                                }, 1000)
                            }, 1000)
                        } else { //TODO maybe move error case into an error status code instead
                            this.errorMessage = 'No credits remaining';
                            this.credits = 0;
                        }
                    });
            },
            finishSpin(num, val) {
                this.vals[num] = val;
                this.spinning[num] = false;
            },
            setX() {
                this.vals[0] = this.vals[1] = this.vals[2] = 'X';
            },
            allSpin() {
                this.spinning[0] = this.spinning[1] = this.spinning[2] = 'X';
            },
        },
        mounted() {
            let self = this;
            this.$nextTick(function () {
                self.credits = window.credits;
            })
        }
    }
</script>

<style scoped>
    .rotate {
        animation: rotation 8s infinite linear;
    }

    @keyframes rotation {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(359deg);
        }
    }

    .slot-row {
        background: #0f6674;
    }

    .slot-item {
        width: 50px;
        text-align: center;
        color: white;
    }
</style>
