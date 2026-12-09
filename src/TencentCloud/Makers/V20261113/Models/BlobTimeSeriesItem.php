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
 * Blob 请求与流量时序点
 *
 * @method string getTimeBucket() 获取<p>时间桶标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeBucket(string $TimeBucket) 设置<p>时间桶标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSimpleOps() 获取<p>简单操作（读）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSimpleOps(integer $SimpleOps) 设置<p>简单操作（读）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getComplexOps() 获取<p>复杂操作（写）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setComplexOps(integer $ComplexOps) 设置<p>复杂操作（写）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEgressBytes() 获取<p>外网出流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEgressBytes(integer $EgressBytes) 设置<p>外网出流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIngressBytes() 获取<p>入流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIngressBytes(integer $IngressBytes) 设置<p>入流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class BlobTimeSeriesItem extends AbstractModel
{
    /**
     * @var string <p>时间桶标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeBucket;

    /**
     * @var integer <p>简单操作（读）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SimpleOps;

    /**
     * @var integer <p>复杂操作（写）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ComplexOps;

    /**
     * @var integer <p>外网出流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EgressBytes;

    /**
     * @var integer <p>入流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IngressBytes;

    /**
     * @param string $TimeBucket <p>时间桶标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SimpleOps <p>简单操作（读）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ComplexOps <p>复杂操作（写）次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EgressBytes <p>外网出流量（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $IngressBytes <p>入流量（字节）</p>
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
        if (array_key_exists("TimeBucket",$param) and $param["TimeBucket"] !== null) {
            $this->TimeBucket = $param["TimeBucket"];
        }

        if (array_key_exists("SimpleOps",$param) and $param["SimpleOps"] !== null) {
            $this->SimpleOps = $param["SimpleOps"];
        }

        if (array_key_exists("ComplexOps",$param) and $param["ComplexOps"] !== null) {
            $this->ComplexOps = $param["ComplexOps"];
        }

        if (array_key_exists("EgressBytes",$param) and $param["EgressBytes"] !== null) {
            $this->EgressBytes = $param["EgressBytes"];
        }

        if (array_key_exists("IngressBytes",$param) and $param["IngressBytes"] !== null) {
            $this->IngressBytes = $param["IngressBytes"];
        }
    }
}
