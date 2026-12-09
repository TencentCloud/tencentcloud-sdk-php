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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云函数与 Agent 错误率时序点
 *
 * @method integer getTs() 获取<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTs(integer $Ts) 设置<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getErrorCount() 获取<p>错误请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorCount(integer $ErrorCount) 设置<p>错误请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalCount() 获取<p>总请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalCount(integer $TotalCount) 设置<p>总请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getErrorRate() 获取<p>错误率（0~1）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorRate(float $ErrorRate) 设置<p>错误率（0~1）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionErrorRatePoint extends AbstractModel
{
    /**
     * @var integer <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ts;

    /**
     * @var integer <p>错误请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorCount;

    /**
     * @var integer <p>总请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalCount;

    /**
     * @var float <p>错误率（0~1）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorRate;

    /**
     * @param integer $Ts <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ErrorCount <p>错误请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalCount <p>总请求数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $ErrorRate <p>错误率（0~1）</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Ts",$param) and $param["Ts"] !== null) {
            $this->Ts = $param["Ts"];
        }

        if (array_key_exists("ErrorCount",$param) and $param["ErrorCount"] !== null) {
            $this->ErrorCount = $param["ErrorCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("ErrorRate",$param) and $param["ErrorRate"] !== null) {
            $this->ErrorRate = $param["ErrorRate"];
        }
    }
}
