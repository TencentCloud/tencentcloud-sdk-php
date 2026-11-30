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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 分析智能体健康度汇总（列表页、详情页、检查页共用）。HealthStatus 由计数推导：Stale 或从未成功检查过返回 UNCHECKED；BlockerCount>0 返回 NEEDS_ACTION；SuggestionCount>0 返回 IMPROVABLE；否则 GOOD。
 *
 * @method string getHealthStatus() 获取健康状态。取值：NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
 * @method void setHealthStatus(string $HealthStatus) 设置健康状态。取值：NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
 * @method boolean getStale() 获取检查后智能体配置或绑定资产有变化，结果已过期
 * @method void setStale(boolean $Stale) 设置检查后智能体配置或绑定资产有变化，结果已过期
 * @method integer getBlockerCount() 获取BLOCKER 级别结论数
 * @method void setBlockerCount(integer $BlockerCount) 设置BLOCKER 级别结论数
 * @method integer getSuggestionCount() 获取SUGGESTION 级别结论数
 * @method void setSuggestionCount(integer $SuggestionCount) 设置SUGGESTION 级别结论数
 * @method integer getHintCount() 获取HINT 级别结论数
 * @method void setHintCount(integer $HintCount) 设置HINT 级别结论数
 * @method string getLastCheckTime() 获取最近一次成功检查的完成时间，毫秒时间戳；从未成功检查过为 0
 * @method void setLastCheckTime(string $LastCheckTime) 设置最近一次成功检查的完成时间，毫秒时间戳；从未成功检查过为 0
 * @method string getRunningCheckId() 获取进行中的检查 ID；空串表示没有进行中的检查
 * @method void setRunningCheckId(string $RunningCheckId) 设置进行中的检查 ID；空串表示没有进行中的检查
 */
class AnalysisAgentHealth extends AbstractModel
{
    /**
     * @var string 健康状态。取值：NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
     */
    public $HealthStatus;

    /**
     * @var boolean 检查后智能体配置或绑定资产有变化，结果已过期
     */
    public $Stale;

    /**
     * @var integer BLOCKER 级别结论数
     */
    public $BlockerCount;

    /**
     * @var integer SUGGESTION 级别结论数
     */
    public $SuggestionCount;

    /**
     * @var integer HINT 级别结论数
     */
    public $HintCount;

    /**
     * @var string 最近一次成功检查的完成时间，毫秒时间戳；从未成功检查过为 0
     */
    public $LastCheckTime;

    /**
     * @var string 进行中的检查 ID；空串表示没有进行中的检查
     */
    public $RunningCheckId;

    /**
     * @param string $HealthStatus 健康状态。取值：NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
     * @param boolean $Stale 检查后智能体配置或绑定资产有变化，结果已过期
     * @param integer $BlockerCount BLOCKER 级别结论数
     * @param integer $SuggestionCount SUGGESTION 级别结论数
     * @param integer $HintCount HINT 级别结论数
     * @param string $LastCheckTime 最近一次成功检查的完成时间，毫秒时间戳；从未成功检查过为 0
     * @param string $RunningCheckId 进行中的检查 ID；空串表示没有进行中的检查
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
        if (array_key_exists("HealthStatus",$param) and $param["HealthStatus"] !== null) {
            $this->HealthStatus = $param["HealthStatus"];
        }

        if (array_key_exists("Stale",$param) and $param["Stale"] !== null) {
            $this->Stale = $param["Stale"];
        }

        if (array_key_exists("BlockerCount",$param) and $param["BlockerCount"] !== null) {
            $this->BlockerCount = $param["BlockerCount"];
        }

        if (array_key_exists("SuggestionCount",$param) and $param["SuggestionCount"] !== null) {
            $this->SuggestionCount = $param["SuggestionCount"];
        }

        if (array_key_exists("HintCount",$param) and $param["HintCount"] !== null) {
            $this->HintCount = $param["HintCount"];
        }

        if (array_key_exists("LastCheckTime",$param) and $param["LastCheckTime"] !== null) {
            $this->LastCheckTime = $param["LastCheckTime"];
        }

        if (array_key_exists("RunningCheckId",$param) and $param["RunningCheckId"] !== null) {
            $this->RunningCheckId = $param["RunningCheckId"];
        }
    }
}
