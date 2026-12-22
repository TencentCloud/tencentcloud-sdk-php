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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云资源配置检查分析趋势统计
 *
 * @method string getDate() 获取<p>日期</p>
 * @method void setDate(string $Date) 设置<p>日期</p>
 * @method integer getRiskCount() 获取<p>风险数量</p>
 * @method void setRiskCount(integer $RiskCount) 设置<p>风险数量</p>
 */
class CFGRiskTrendPoint extends AbstractModel
{
    /**
     * @var string <p>日期</p>
     */
    public $Date;

    /**
     * @var integer <p>风险数量</p>
     */
    public $RiskCount;

    /**
     * @param string $Date <p>日期</p>
     * @param integer $RiskCount <p>风险数量</p>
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
        if (array_key_exists("Date",$param) and $param["Date"] !== null) {
            $this->Date = $param["Date"];
        }

        if (array_key_exists("RiskCount",$param) and $param["RiskCount"] !== null) {
            $this->RiskCount = $param["RiskCount"];
        }
    }
}
