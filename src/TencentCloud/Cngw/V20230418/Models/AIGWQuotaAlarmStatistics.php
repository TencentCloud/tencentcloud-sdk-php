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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI 网关配额告警统计。统计维度支持消费者和消费者组，计数单位为已启用的配额规则条数。 当配额规则的作用域（Scope）为指定子资源（Specified）时，该规则的告警级别取其所有子资源中的最高告警级别，并以此级别计入对应的告警统计。
 *
 * @method integer getExceededCount() 获取<p>超限个数</p>
 * @method void setExceededCount(integer $ExceededCount) 设置<p>超限个数</p>
 * @method integer getNearLimitCount() 获取<p>临近限制个数</p>
 * @method void setNearLimitCount(integer $NearLimitCount) 设置<p>临近限制个数</p>
 * @method integer getWarningCount() 获取<p>预警个数</p>
 * @method void setWarningCount(integer $WarningCount) 设置<p>预警个数</p>
 * @method integer getTotalAlarmCount() 获取<p>预警总数</p>
 * @method void setTotalAlarmCount(integer $TotalAlarmCount) 设置<p>预警总数</p>
 */
class AIGWQuotaAlarmStatistics extends AbstractModel
{
    /**
     * @var integer <p>超限个数</p>
     */
    public $ExceededCount;

    /**
     * @var integer <p>临近限制个数</p>
     */
    public $NearLimitCount;

    /**
     * @var integer <p>预警个数</p>
     */
    public $WarningCount;

    /**
     * @var integer <p>预警总数</p>
     */
    public $TotalAlarmCount;

    /**
     * @param integer $ExceededCount <p>超限个数</p>
     * @param integer $NearLimitCount <p>临近限制个数</p>
     * @param integer $WarningCount <p>预警个数</p>
     * @param integer $TotalAlarmCount <p>预警总数</p>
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
        if (array_key_exists("ExceededCount",$param) and $param["ExceededCount"] !== null) {
            $this->ExceededCount = $param["ExceededCount"];
        }

        if (array_key_exists("NearLimitCount",$param) and $param["NearLimitCount"] !== null) {
            $this->NearLimitCount = $param["NearLimitCount"];
        }

        if (array_key_exists("WarningCount",$param) and $param["WarningCount"] !== null) {
            $this->WarningCount = $param["WarningCount"];
        }

        if (array_key_exists("TotalAlarmCount",$param) and $param["TotalAlarmCount"] !== null) {
            $this->TotalAlarmCount = $param["TotalAlarmCount"];
        }
    }
}
