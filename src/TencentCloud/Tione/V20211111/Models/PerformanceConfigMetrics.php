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
 * 单个模型在单个压测配置下的评测结果
 *
 * @method string getConfigName() 获取<p>压测配置名称</p>
 * @method void setConfigName(string $ConfigName) 设置<p>压测配置名称</p>
 * @method string getStatus() 获取<p>该配置下的评测状态</p><p>枚举值：</p><ul><li>COMPLETED： 配置任务完成</li></ul>
 * @method void setStatus(string $Status) 设置<p>该配置下的评测状态</p><p>枚举值：</p><ul><li>COMPLETED： 配置任务完成</li></ul>
 * @method string getFailureCode() 获取<p>失败时的错误码</p>
 * @method void setFailureCode(string $FailureCode) 设置<p>失败时的错误码</p>
 * @method string getFailureReason() 获取<p>失败后的详细错误信息</p>
 * @method void setFailureReason(string $FailureReason) 设置<p>失败后的详细错误信息</p>
 * @method string getMode() 获取<p>该配置的评测模式</p><p>枚举值：</p><ul><li>CONCURRENCY_TEST： 多并发压测</li></ul>
 * @method void setMode(string $Mode) 设置<p>该配置的评测模式</p><p>枚举值：</p><ul><li>CONCURRENCY_TEST： 多并发压测</li></ul>
 * @method array getStageMetrics() 获取<p>各阶段（并发数/梯度）的指标结果</p>
 * @method void setStageMetrics(array $StageMetrics) 设置<p>各阶段（并发数/梯度）的指标结果</p>
 * @method integer getDurationInSeconds() 获取<p>配置压测执行时长</p>
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置<p>配置压测执行时长</p>
 * @method ReplayComparison getReplayComparison() 获取仅 LOG_REPLAY 模式有值：本次回放结果与 CLS 原始日志记录值的聚合对比
 * @method void setReplayComparison(ReplayComparison $ReplayComparison) 设置仅 LOG_REPLAY 模式有值：本次回放结果与 CLS 原始日志记录值的聚合对比
 */
class PerformanceConfigMetrics extends AbstractModel
{
    /**
     * @var string <p>压测配置名称</p>
     */
    public $ConfigName;

    /**
     * @var string <p>该配置下的评测状态</p><p>枚举值：</p><ul><li>COMPLETED： 配置任务完成</li></ul>
     */
    public $Status;

    /**
     * @var string <p>失败时的错误码</p>
     */
    public $FailureCode;

    /**
     * @var string <p>失败后的详细错误信息</p>
     */
    public $FailureReason;

    /**
     * @var string <p>该配置的评测模式</p><p>枚举值：</p><ul><li>CONCURRENCY_TEST： 多并发压测</li></ul>
     */
    public $Mode;

    /**
     * @var array <p>各阶段（并发数/梯度）的指标结果</p>
     */
    public $StageMetrics;

    /**
     * @var integer <p>配置压测执行时长</p>
     */
    public $DurationInSeconds;

    /**
     * @var ReplayComparison 仅 LOG_REPLAY 模式有值：本次回放结果与 CLS 原始日志记录值的聚合对比
     */
    public $ReplayComparison;

    /**
     * @param string $ConfigName <p>压测配置名称</p>
     * @param string $Status <p>该配置下的评测状态</p><p>枚举值：</p><ul><li>COMPLETED： 配置任务完成</li></ul>
     * @param string $FailureCode <p>失败时的错误码</p>
     * @param string $FailureReason <p>失败后的详细错误信息</p>
     * @param string $Mode <p>该配置的评测模式</p><p>枚举值：</p><ul><li>CONCURRENCY_TEST： 多并发压测</li></ul>
     * @param array $StageMetrics <p>各阶段（并发数/梯度）的指标结果</p>
     * @param integer $DurationInSeconds <p>配置压测执行时长</p>
     * @param ReplayComparison $ReplayComparison 仅 LOG_REPLAY 模式有值：本次回放结果与 CLS 原始日志记录值的聚合对比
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
        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("StageMetrics",$param) and $param["StageMetrics"] !== null) {
            $this->StageMetrics = [];
            foreach ($param["StageMetrics"] as $key => $value){
                $obj = new PerformanceStageMetrics();
                $obj->deserialize($value);
                array_push($this->StageMetrics, $obj);
            }
        }

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
        }

        if (array_key_exists("ReplayComparison",$param) and $param["ReplayComparison"] !== null) {
            $this->ReplayComparison = new ReplayComparison();
            $this->ReplayComparison->deserialize($param["ReplayComparison"]);
        }
    }
}
