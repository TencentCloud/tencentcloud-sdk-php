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
 * CLS 日志数据回放模式配置
 *
 * @method float getWarmupRatio() 获取预热比例，范围 [0, 1]，例如 0.1 表示用前 10% 的回放数据进行预热
 * @method void setWarmupRatio(float $WarmupRatio) 设置预热比例，范围 [0, 1]，例如 0.1 表示用前 10% 的回放数据进行预热
 * @method string getReplayMode() 获取回放模式 "BY_TIMESTAMP":  按时间戳回放，按日志原始时间间隔还原真实流量节奏 "BY_CONCURRENCY": 多并发回放，以固定并发回放日志请求 "BY_SESSION_ID": 按 session id 回放，按会话粒度组织并回放请求
 * @method void setReplayMode(string $ReplayMode) 设置回放模式 "BY_TIMESTAMP":  按时间戳回放，按日志原始时间间隔还原真实流量节奏 "BY_CONCURRENCY": 多并发回放，以固定并发回放日志请求 "BY_SESSION_ID": 按 session id 回放，按会话粒度组织并回放请求
 * @method string getSessionIdField() 获取数据集中 session id 对应的字段名
 * @method void setSessionIdField(string $SessionIdField) 设置数据集中 session id 对应的字段名
 * @method string getTimestampField() 获取数据集中时间戳对应的字段名
 * @method void setTimestampField(string $TimestampField) 设置数据集中时间戳对应的字段名
 * @method string getRequestBodyField() 获取数据集中请求体对应的字段名
 * @method void setRequestBodyField(string $RequestBodyField) 设置数据集中请求体对应的字段名
 * @method integer getMaxConcurrency() 获取并发上限
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置并发上限
 * @method EvaluationStoppingCondition getStoppingCondition() 获取终止条件
 * @method void setStoppingCondition(EvaluationStoppingCondition $StoppingCondition) 设置终止条件
 * @method string getDynamicConcurrencyControl() 获取动态控制并发的配置，JSON 格式的字符串 根据运行时指标动态调整并发，目前仅支持 ttft、tpm 两类指标，填写示例：{"ttft": 2.0, "tpm": 100000}
 * @method void setDynamicConcurrencyControl(string $DynamicConcurrencyControl) 设置动态控制并发的配置，JSON 格式的字符串 根据运行时指标动态调整并发，目前仅支持 ttft、tpm 两类指标，填写示例：{"ttft": 2.0, "tpm": 100000}
 */
class LogReplayConfig extends AbstractModel
{
    /**
     * @var float 预热比例，范围 [0, 1]，例如 0.1 表示用前 10% 的回放数据进行预热
     */
    public $WarmupRatio;

    /**
     * @var string 回放模式 "BY_TIMESTAMP":  按时间戳回放，按日志原始时间间隔还原真实流量节奏 "BY_CONCURRENCY": 多并发回放，以固定并发回放日志请求 "BY_SESSION_ID": 按 session id 回放，按会话粒度组织并回放请求
     */
    public $ReplayMode;

    /**
     * @var string 数据集中 session id 对应的字段名
     */
    public $SessionIdField;

    /**
     * @var string 数据集中时间戳对应的字段名
     */
    public $TimestampField;

    /**
     * @var string 数据集中请求体对应的字段名
     */
    public $RequestBodyField;

    /**
     * @var integer 并发上限
     */
    public $MaxConcurrency;

    /**
     * @var EvaluationStoppingCondition 终止条件
     */
    public $StoppingCondition;

    /**
     * @var string 动态控制并发的配置，JSON 格式的字符串 根据运行时指标动态调整并发，目前仅支持 ttft、tpm 两类指标，填写示例：{"ttft": 2.0, "tpm": 100000}
     */
    public $DynamicConcurrencyControl;

    /**
     * @param float $WarmupRatio 预热比例，范围 [0, 1]，例如 0.1 表示用前 10% 的回放数据进行预热
     * @param string $ReplayMode 回放模式 "BY_TIMESTAMP":  按时间戳回放，按日志原始时间间隔还原真实流量节奏 "BY_CONCURRENCY": 多并发回放，以固定并发回放日志请求 "BY_SESSION_ID": 按 session id 回放，按会话粒度组织并回放请求
     * @param string $SessionIdField 数据集中 session id 对应的字段名
     * @param string $TimestampField 数据集中时间戳对应的字段名
     * @param string $RequestBodyField 数据集中请求体对应的字段名
     * @param integer $MaxConcurrency 并发上限
     * @param EvaluationStoppingCondition $StoppingCondition 终止条件
     * @param string $DynamicConcurrencyControl 动态控制并发的配置，JSON 格式的字符串 根据运行时指标动态调整并发，目前仅支持 ttft、tpm 两类指标，填写示例：{"ttft": 2.0, "tpm": 100000}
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
        if (array_key_exists("WarmupRatio",$param) and $param["WarmupRatio"] !== null) {
            $this->WarmupRatio = $param["WarmupRatio"];
        }

        if (array_key_exists("ReplayMode",$param) and $param["ReplayMode"] !== null) {
            $this->ReplayMode = $param["ReplayMode"];
        }

        if (array_key_exists("SessionIdField",$param) and $param["SessionIdField"] !== null) {
            $this->SessionIdField = $param["SessionIdField"];
        }

        if (array_key_exists("TimestampField",$param) and $param["TimestampField"] !== null) {
            $this->TimestampField = $param["TimestampField"];
        }

        if (array_key_exists("RequestBodyField",$param) and $param["RequestBodyField"] !== null) {
            $this->RequestBodyField = $param["RequestBodyField"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }

        if (array_key_exists("StoppingCondition",$param) and $param["StoppingCondition"] !== null) {
            $this->StoppingCondition = new EvaluationStoppingCondition();
            $this->StoppingCondition->deserialize($param["StoppingCondition"]);
        }

        if (array_key_exists("DynamicConcurrencyControl",$param) and $param["DynamicConcurrencyControl"] !== null) {
            $this->DynamicConcurrencyControl = $param["DynamicConcurrencyControl"];
        }
    }
}
