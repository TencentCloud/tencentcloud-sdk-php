<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型性能评测容量探测模式配置
 *
 * @method string getTestMethod() 获取测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量）
 * @method void setTestMethod(string $TestMethod) 设置测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量）
 * @method integer getStartConcurrency() 获取起始并发数
 * @method void setStartConcurrency(integer $StartConcurrency) 设置起始并发数
 * @method integer getConcurrencyIncrement() 获取递增步长
 * @method void setConcurrencyIncrement(integer $ConcurrencyIncrement) 设置递增步长
 * @method integer getStepDurationInSeconds() 获取梯度时长（秒），每个梯度持续的时间
 * @method void setStepDurationInSeconds(integer $StepDurationInSeconds) 设置梯度时长（秒），每个梯度持续的时间
 * @method integer getInputTokenNumber() 获取输入长度（Token 数）
 * @method void setInputTokenNumber(integer $InputTokenNumber) 设置输入长度（Token 数）
 * @method integer getOutputTokenNumber() 获取输出长度（Token 数）
 * @method void setOutputTokenNumber(integer $OutputTokenNumber) 设置输出长度（Token 数）
 * @method WarmupConfig getWarmupConfig() 获取预热配置
 * @method void setWarmupConfig(WarmupConfig $WarmupConfig) 设置预热配置
 * @method EvaluationStoppingCondition getStoppingCondition() 获取终止条件
 * @method void setStoppingCondition(EvaluationStoppingCondition $StoppingCondition) 设置终止条件
 * @method string getSendingStrategy() 获取发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
 * @method void setSendingStrategy(string $SendingStrategy) 设置发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
 * @method float getTargetTPM() 获取目标 TPM，单位为万 TPM，例如 20 表示 200000 TPM
 * @method void setTargetTPM(float $TargetTPM) 设置目标 TPM，单位为万 TPM，例如 20 表示 200000 TPM
 * @method array getTPMProbeRatios() 获取TPM 探测比例，例如 [0.5, 0.75, 1, 1.2] 表示探测达到 50%、75%、100%、120% 目标 TPM 时的性能表现
 * @method void setTPMProbeRatios(array $TPMProbeRatios) 设置TPM 探测比例，例如 [0.5, 0.75, 1, 1.2] 表示探测达到 50%、75%、100%、120% 目标 TPM 时的性能表现
 * @method integer getTargetTPMInSeconds() 获取达到目标 TPM 后的持续压测时长（秒）
 * @method void setTargetTPMInSeconds(integer $TargetTPMInSeconds) 设置达到目标 TPM 后的持续压测时长（秒）
 */
class CapacityProbingConfig extends AbstractModel
{
    /**
     * @var string 测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量）
     */
    public $TestMethod;

    /**
     * @var integer 起始并发数
     */
    public $StartConcurrency;

    /**
     * @var integer 递增步长
     */
    public $ConcurrencyIncrement;

    /**
     * @var integer 梯度时长（秒），每个梯度持续的时间
     */
    public $StepDurationInSeconds;

    /**
     * @var integer 输入长度（Token 数）
     */
    public $InputTokenNumber;

    /**
     * @var integer 输出长度（Token 数）
     */
    public $OutputTokenNumber;

    /**
     * @var WarmupConfig 预热配置
     */
    public $WarmupConfig;

    /**
     * @var EvaluationStoppingCondition 终止条件
     */
    public $StoppingCondition;

    /**
     * @var string 发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
     */
    public $SendingStrategy;

    /**
     * @var float 目标 TPM，单位为万 TPM，例如 20 表示 200000 TPM
     */
    public $TargetTPM;

    /**
     * @var array TPM 探测比例，例如 [0.5, 0.75, 1, 1.2] 表示探测达到 50%、75%、100%、120% 目标 TPM 时的性能表现
     */
    public $TPMProbeRatios;

    /**
     * @var integer 达到目标 TPM 后的持续压测时长（秒）
     */
    public $TargetTPMInSeconds;

    /**
     * @param string $TestMethod 测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量）
     * @param integer $StartConcurrency 起始并发数
     * @param integer $ConcurrencyIncrement 递增步长
     * @param integer $StepDurationInSeconds 梯度时长（秒），每个梯度持续的时间
     * @param integer $InputTokenNumber 输入长度（Token 数）
     * @param integer $OutputTokenNumber 输出长度（Token 数）
     * @param WarmupConfig $WarmupConfig 预热配置
     * @param EvaluationStoppingCondition $StoppingCondition 终止条件
     * @param string $SendingStrategy 发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
     * @param float $TargetTPM 目标 TPM，单位为万 TPM，例如 20 表示 200000 TPM
     * @param array $TPMProbeRatios TPM 探测比例，例如 [0.5, 0.75, 1, 1.2] 表示探测达到 50%、75%、100%、120% 目标 TPM 时的性能表现
     * @param integer $TargetTPMInSeconds 达到目标 TPM 后的持续压测时长（秒）
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("TestMethod",$param) and $param["TestMethod"] !== null) {
            $this->TestMethod = $param["TestMethod"];
        }

        if (array_key_exists("StartConcurrency",$param) and $param["StartConcurrency"] !== null) {
            $this->StartConcurrency = $param["StartConcurrency"];
        }

        if (array_key_exists("ConcurrencyIncrement",$param) and $param["ConcurrencyIncrement"] !== null) {
            $this->ConcurrencyIncrement = $param["ConcurrencyIncrement"];
        }

        if (array_key_exists("StepDurationInSeconds",$param) and $param["StepDurationInSeconds"] !== null) {
            $this->StepDurationInSeconds = $param["StepDurationInSeconds"];
        }

        if (array_key_exists("InputTokenNumber",$param) and $param["InputTokenNumber"] !== null) {
            $this->InputTokenNumber = $param["InputTokenNumber"];
        }

        if (array_key_exists("OutputTokenNumber",$param) and $param["OutputTokenNumber"] !== null) {
            $this->OutputTokenNumber = $param["OutputTokenNumber"];
        }

        if (array_key_exists("WarmupConfig",$param) and $param["WarmupConfig"] !== null) {
            $this->WarmupConfig = new WarmupConfig();
            $this->WarmupConfig->deserialize($param["WarmupConfig"]);
        }

        if (array_key_exists("StoppingCondition",$param) and $param["StoppingCondition"] !== null) {
            $this->StoppingCondition = new EvaluationStoppingCondition();
            $this->StoppingCondition->deserialize($param["StoppingCondition"]);
        }

        if (array_key_exists("SendingStrategy",$param) and $param["SendingStrategy"] !== null) {
            $this->SendingStrategy = $param["SendingStrategy"];
        }

        if (array_key_exists("TargetTPM",$param) and $param["TargetTPM"] !== null) {
            $this->TargetTPM = $param["TargetTPM"];
        }

        if (array_key_exists("TPMProbeRatios",$param) and $param["TPMProbeRatios"] !== null) {
            $this->TPMProbeRatios = $param["TPMProbeRatios"];
        }

        if (array_key_exists("TargetTPMInSeconds",$param) and $param["TargetTPMInSeconds"] !== null) {
            $this->TargetTPMInSeconds = $param["TargetTPMInSeconds"];
        }
    }
}
