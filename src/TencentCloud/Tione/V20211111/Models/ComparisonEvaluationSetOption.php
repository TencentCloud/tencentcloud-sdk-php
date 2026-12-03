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
 * 任务报告对比的评测项选项，含是否为共同评测项及其指标选项
 *
 * @method ComparisonEvaluationSetKey getKey() 获取效果评测的键为 Category 加评测项ID，性能评测额外包含压测配置名称
 * @method void setKey(ComparisonEvaluationSetKey $Key) 设置效果评测的键为 Category 加评测项ID，性能评测额外包含压测配置名称
 * @method array getMetricOptions() 获取该评测项下的可选指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricOptions(array $MetricOptions) 设置该评测项下的可选指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsCommon() 获取是否为共同评测集：该评测类型下全部已选模型的 CurrentTask 都存在这个评测集键 交集按评测类型分别计算，不跨类型求交，否则混选效果和性能基线时必然为空
 * @method void setIsCommon(boolean $IsCommon) 设置是否为共同评测集：该评测类型下全部已选模型的 CurrentTask 都存在这个评测集键 交集按评测类型分别计算，不跨类型求交，否则混选效果和性能基线时必然为空
 * @method boolean getDefaultSelected() 获取每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
 * @method void setDefaultSelected(boolean $DefaultSelected) 设置每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
 */
class ComparisonEvaluationSetOption extends AbstractModel
{
    /**
     * @var ComparisonEvaluationSetKey 效果评测的键为 Category 加评测项ID，性能评测额外包含压测配置名称
     */
    public $Key;

    /**
     * @var array 该评测项下的可选指标
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricOptions;

    /**
     * @var boolean 是否为共同评测集：该评测类型下全部已选模型的 CurrentTask 都存在这个评测集键 交集按评测类型分别计算，不跨类型求交，否则混选效果和性能基线时必然为空
     */
    public $IsCommon;

    /**
     * @var boolean 每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
     */
    public $DefaultSelected;

    /**
     * @param ComparisonEvaluationSetKey $Key 效果评测的键为 Category 加评测项ID，性能评测额外包含压测配置名称
     * @param array $MetricOptions 该评测项下的可选指标
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsCommon 是否为共同评测集：该评测类型下全部已选模型的 CurrentTask 都存在这个评测集键 交集按评测类型分别计算，不跨类型求交，否则混选效果和性能基线时必然为空
     * @param boolean $DefaultSelected 每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = new ComparisonEvaluationSetKey();
            $this->Key->deserialize($param["Key"]);
        }

        if (array_key_exists("MetricOptions",$param) and $param["MetricOptions"] !== null) {
            $this->MetricOptions = [];
            foreach ($param["MetricOptions"] as $key => $value){
                $obj = new ComparisonMetricOption();
                $obj->deserialize($value);
                array_push($this->MetricOptions, $obj);
            }
        }

        if (array_key_exists("IsCommon",$param) and $param["IsCommon"] !== null) {
            $this->IsCommon = $param["IsCommon"];
        }

        if (array_key_exists("DefaultSelected",$param) and $param["DefaultSelected"] !== null) {
            $this->DefaultSelected = $param["DefaultSelected"];
        }
    }
}
