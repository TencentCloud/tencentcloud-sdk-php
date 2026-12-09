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
 * 单指标时序与汇总统计
 *
 * @method string getMetricName() 获取<p>指标名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricName(string $MetricName) 设置<p>指标名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getSum() 获取<p>区间累计值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSum(float $Sum) 设置<p>区间累计值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getMax() 获取<p>区间最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMax(float $Max) 设置<p>区间最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getAvg() 获取<p>区间均值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvg(float $Avg) 设置<p>区间均值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDetail() 获取<p>时序明细点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDetail(array $Detail) 设置<p>时序明细点</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MetricTypeValue extends AbstractModel
{
    /**
     * @var string <p>指标名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricName;

    /**
     * @var float <p>区间累计值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Sum;

    /**
     * @var float <p>区间最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Max;

    /**
     * @var float <p>区间均值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Avg;

    /**
     * @var array <p>时序明细点</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Detail;

    /**
     * @param string $MetricName <p>指标名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Sum <p>区间累计值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Max <p>区间最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Avg <p>区间均值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Detail <p>时序明细点</p>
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
        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }

        if (array_key_exists("Sum",$param) and $param["Sum"] !== null) {
            $this->Sum = $param["Sum"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Avg",$param) and $param["Avg"] !== null) {
            $this->Avg = $param["Avg"];
        }

        if (array_key_exists("Detail",$param) and $param["Detail"] !== null) {
            $this->Detail = [];
            foreach ($param["Detail"] as $key => $value){
                $obj = new TimingDetail();
                $obj->deserialize($value);
                array_push($this->Detail, $obj);
            }
        }
    }
}
