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
 * 模型性能评测多并发模式配置
 *
 * @method string getTestMethod() 获取测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量），默认 `BY_DURATION`
 * @method void setTestMethod(string $TestMethod) 设置测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量），默认 `BY_DURATION`
 * @method array getConcurrency() 获取并发数
 * @method void setConcurrency(array $Concurrency) 设置并发数
 * @method integer getContextLength() 获取上下文上限长度
 * @method void setContextLength(integer $ContextLength) 设置上下文上限长度
 * @method integer getInputTokenNumber() 获取输入长度（Token 数）
 * @method void setInputTokenNumber(integer $InputTokenNumber) 设置输入长度（Token 数）
 * @method integer getOutputTokenNumber() 获取输出长度（Token 数）
 * @method void setOutputTokenNumber(integer $OutputTokenNumber) 设置输出长度（Token 数）
 * @method integer getDurationInSeconds() 获取评测持续时间（秒），TestMethod 为 `BY_DURATION` 时生效
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置评测持续时间（秒），TestMethod 为 `BY_DURATION` 时生效
 * @method array getRequestNumber() 获取请求数（与并发数对应），TestMethod 为 `BY_REQUEST_COUNT` 时生效
 * @method void setRequestNumber(array $RequestNumber) 设置请求数（与并发数对应），TestMethod 为 `BY_REQUEST_COUNT` 时生效
 * @method WarmupConfig getWarmupConfig() 获取预热配置
 * @method void setWarmupConfig(WarmupConfig $WarmupConfig) 设置预热配置
 * @method EvaluationStoppingCondition getStoppingCondition() 获取终止条件
 * @method void setStoppingCondition(EvaluationStoppingCondition $StoppingCondition) 设置终止条件
 * @method string getSendingStrategy() 获取发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
 * @method void setSendingStrategy(string $SendingStrategy) 设置发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
 */
class ConcurrencyTestConfig extends AbstractModel
{
    /**
     * @var string 测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量），默认 `BY_DURATION`
     */
    public $TestMethod;

    /**
     * @var array 并发数
     */
    public $Concurrency;

    /**
     * @var integer 上下文上限长度
     */
    public $ContextLength;

    /**
     * @var integer 输入长度（Token 数）
     */
    public $InputTokenNumber;

    /**
     * @var integer 输出长度（Token 数）
     */
    public $OutputTokenNumber;

    /**
     * @var integer 评测持续时间（秒），TestMethod 为 `BY_DURATION` 时生效
     */
    public $DurationInSeconds;

    /**
     * @var array 请求数（与并发数对应），TestMethod 为 `BY_REQUEST_COUNT` 时生效
     */
    public $RequestNumber;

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
     * @param string $TestMethod 测试方式，取值为 `BY_DURATION`（按时间）或 `BY_REQUEST_COUNT`（按请求数量），默认 `BY_DURATION`
     * @param array $Concurrency 并发数
     * @param integer $ContextLength 上下文上限长度
     * @param integer $InputTokenNumber 输入长度（Token 数）
     * @param integer $OutputTokenNumber 输出长度（Token 数）
     * @param integer $DurationInSeconds 评测持续时间（秒），TestMethod 为 `BY_DURATION` 时生效
     * @param array $RequestNumber 请求数（与并发数对应），TestMethod 为 `BY_REQUEST_COUNT` 时生效
     * @param WarmupConfig $WarmupConfig 预热配置
     * @param EvaluationStoppingCondition $StoppingCondition 终止条件
     * @param string $SendingStrategy 发送策略，`WAITING` 表示等待 worker 收到响应，`CONTINUOUS` 表示不等待持续发送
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

        if (array_key_exists("Concurrency",$param) and $param["Concurrency"] !== null) {
            $this->Concurrency = $param["Concurrency"];
        }

        if (array_key_exists("ContextLength",$param) and $param["ContextLength"] !== null) {
            $this->ContextLength = $param["ContextLength"];
        }

        if (array_key_exists("InputTokenNumber",$param) and $param["InputTokenNumber"] !== null) {
            $this->InputTokenNumber = $param["InputTokenNumber"];
        }

        if (array_key_exists("OutputTokenNumber",$param) and $param["OutputTokenNumber"] !== null) {
            $this->OutputTokenNumber = $param["OutputTokenNumber"];
        }

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
        }

        if (array_key_exists("RequestNumber",$param) and $param["RequestNumber"] !== null) {
            $this->RequestNumber = $param["RequestNumber"];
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
    }
}
