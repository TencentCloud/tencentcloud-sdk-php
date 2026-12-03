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
 * 主观评测对比数据
 *
 * @method string getMetricName() 获取当前是哪个指标对应的数据
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricName(string $MetricName) 设置当前是哪个指标对应的数据
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSubevalCompMetrics() 获取主观评测对比表格数据点
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubevalCompMetrics(array $SubevalCompMetrics) 设置主观评测对比表格数据点
注意：此字段可能返回 null，表示取不到有效值。
 */
class SubevalCompResult extends AbstractModel
{
    /**
     * @var string 当前是哪个指标对应的数据
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricName;

    /**
     * @var array 主观评测对比表格数据点
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubevalCompMetrics;

    /**
     * @param string $MetricName 当前是哪个指标对应的数据
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SubevalCompMetrics 主观评测对比表格数据点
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

        if (array_key_exists("SubevalCompMetrics",$param) and $param["SubevalCompMetrics"] !== null) {
            $this->SubevalCompMetrics = [];
            foreach ($param["SubevalCompMetrics"] as $key => $value){
                $obj = new SubevalCompMetric();
                $obj->deserialize($value);
                array_push($this->SubevalCompMetrics, $obj);
            }
        }
    }
}
