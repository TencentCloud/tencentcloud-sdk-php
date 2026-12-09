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
 * 云函数与 Agent 应用层状态码分布时序点
 *
 * @method integer getTs() 获取<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTs(integer $Ts) 设置<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCode2xx() 获取<p>2xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCode2xx(integer $Code2xx) 设置<p>2xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCode3xx() 获取<p>3xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCode3xx(integer $Code3xx) 设置<p>3xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCode4xx() 获取<p>4xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCode4xx(integer $Code4xx) 设置<p>4xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCode5xx() 获取<p>5xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCode5xx(integer $Code5xx) 设置<p>5xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionStatusCodePoint extends AbstractModel
{
    /**
     * @var integer <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ts;

    /**
     * @var integer <p>2xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Code2xx;

    /**
     * @var integer <p>3xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Code3xx;

    /**
     * @var integer <p>4xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Code4xx;

    /**
     * @var integer <p>5xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Code5xx;

    /**
     * @param integer $Ts <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Code2xx <p>2xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Code3xx <p>3xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Code4xx <p>4xx 次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Code5xx <p>5xx 次数</p>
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

        if (array_key_exists("Code2xx",$param) and $param["Code2xx"] !== null) {
            $this->Code2xx = $param["Code2xx"];
        }

        if (array_key_exists("Code3xx",$param) and $param["Code3xx"] !== null) {
            $this->Code3xx = $param["Code3xx"];
        }

        if (array_key_exists("Code4xx",$param) and $param["Code4xx"] !== null) {
            $this->Code4xx = $param["Code4xx"];
        }

        if (array_key_exists("Code5xx",$param) and $param["Code5xx"] !== null) {
            $this->Code5xx = $param["Code5xx"];
        }
    }
}
