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
namespace TencentCloud\Monitor\V20180724\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 监控数据点
 *
 * @method array getDimensions() 获取<p>实例对象维度组合</p>
 * @method void setDimensions(array $Dimensions) 设置<p>实例对象维度组合</p>
 * @method array getTimestamps() 获取<p>时间戳数组，表示那些时间点有数据，缺失的时间戳，没有数据点，可以理解为掉点了</p>
 * @method void setTimestamps(array $Timestamps) 设置<p>时间戳数组，表示那些时间点有数据，缺失的时间戳，没有数据点，可以理解为掉点了</p>
 * @method array getValues() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
 * @method void setValues(array $Values) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
 * @method array getMaxValues() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaxValues(array $MaxValues) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getMinValues() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMinValues(array $MinValues) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAvgValues() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvgValues(array $AvgValues) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getP50Values() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setP50Values(array $P50Values) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getP90Values() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setP90Values(array $P90Values) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getP95Values() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setP95Values(array $P95Values) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getP99Values() 获取<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setP99Values(array $P99Values) 设置<p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class DataPoint extends AbstractModel
{
    /**
     * @var array <p>实例对象维度组合</p>
     */
    public $Dimensions;

    /**
     * @var array <p>时间戳数组，表示那些时间点有数据，缺失的时间戳，没有数据点，可以理解为掉点了</p>
     */
    public $Timestamps;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
     */
    public $Values;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaxValues;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MinValues;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AvgValues;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $P50Values;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $P90Values;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $P95Values;

    /**
     * @var array <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $P99Values;

    /**
     * @param array $Dimensions <p>实例对象维度组合</p>
     * @param array $Timestamps <p>时间戳数组，表示那些时间点有数据，缺失的时间戳，没有数据点，可以理解为掉点了</p>
     * @param array $Values <p>监控值数组，该数组和Timestamps一一对应</p>
     * @param array $MaxValues <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $MinValues <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $AvgValues <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $P50Values <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $P90Values <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $P95Values <p>监控值数组，该数组和Timestamps一一对应</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $P99Values <p>监控值数组，该数组和Timestamps一一对应</p>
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
        if (array_key_exists("Dimensions",$param) and $param["Dimensions"] !== null) {
            $this->Dimensions = [];
            foreach ($param["Dimensions"] as $key => $value){
                $obj = new Dimension();
                $obj->deserialize($value);
                array_push($this->Dimensions, $obj);
            }
        }

        if (array_key_exists("Timestamps",$param) and $param["Timestamps"] !== null) {
            $this->Timestamps = $param["Timestamps"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }

        if (array_key_exists("MaxValues",$param) and $param["MaxValues"] !== null) {
            $this->MaxValues = $param["MaxValues"];
        }

        if (array_key_exists("MinValues",$param) and $param["MinValues"] !== null) {
            $this->MinValues = $param["MinValues"];
        }

        if (array_key_exists("AvgValues",$param) and $param["AvgValues"] !== null) {
            $this->AvgValues = $param["AvgValues"];
        }

        if (array_key_exists("P50Values",$param) and $param["P50Values"] !== null) {
            $this->P50Values = $param["P50Values"];
        }

        if (array_key_exists("P90Values",$param) and $param["P90Values"] !== null) {
            $this->P90Values = $param["P90Values"];
        }

        if (array_key_exists("P95Values",$param) and $param["P95Values"] !== null) {
            $this->P95Values = $param["P95Values"];
        }

        if (array_key_exists("P99Values",$param) and $param["P99Values"] !== null) {
            $this->P99Values = $param["P99Values"];
        }
    }
}
