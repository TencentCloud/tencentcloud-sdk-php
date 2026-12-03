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
 * 基线对比中的评测项选项，含是否为已选基线的共同评测项及其指标选项
 *
 * @method ComparisonEvaluationSetKey getKey() 获取效果基线的键为 Category + EvaluationSetId，性能基线额外包含 ConfigName
 * @method void setKey(ComparisonEvaluationSetKey $Key) 设置效果基线的键为 Category + EvaluationSetId，性能基线额外包含 ConfigName
 * @method boolean getIsCommon() 获取是否为共同评测集；交集按评测类型分别计算 QUALITY 评测集在全部已选 QUALITY 基线中都存在即为共同，EFFICIENCY 同理 不做跨类型交集：已选基线可以同时含效果和性能基线，跨类型求交必然为空
 * @method void setIsCommon(boolean $IsCommon) 设置是否为共同评测集；交集按评测类型分别计算 QUALITY 评测集在全部已选 QUALITY 基线中都存在即为共同，EFFICIENCY 同理 不做跨类型交集：已选基线可以同时含效果和性能基线，跨类型求交必然为空
 * @method boolean getDefaultSelected() 获取每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
 * @method void setDefaultSelected(boolean $DefaultSelected) 设置每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
 * @method array getMetricOptions() 获取该评测项下的可选指标，按指标名升序
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricOptions(array $MetricOptions) 设置该评测项下的可选指标，按指标名升序
注意：此字段可能返回 null，表示取不到有效值。
 */
class BaselineComparisonEvaluationSetOption extends AbstractModel
{
    /**
     * @var ComparisonEvaluationSetKey 效果基线的键为 Category + EvaluationSetId，性能基线额外包含 ConfigName
     */
    public $Key;

    /**
     * @var boolean 是否为共同评测集；交集按评测类型分别计算 QUALITY 评测集在全部已选 QUALITY 基线中都存在即为共同，EFFICIENCY 同理 不做跨类型交集：已选基线可以同时含效果和性能基线，跨类型求交必然为空
     */
    public $IsCommon;

    /**
     * @var boolean 每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
     */
    public $DefaultSelected;

    /**
     * @var array 该评测项下的可选指标，按指标名升序
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricOptions;

    /**
     * @param ComparisonEvaluationSetKey $Key 效果基线的键为 Category + EvaluationSetId，性能基线额外包含 ConfigName
     * @param boolean $IsCommon 是否为共同评测集；交集按评测类型分别计算 QUALITY 评测集在全部已选 QUALITY 基线中都存在即为共同，EFFICIENCY 同理 不做跨类型交集：已选基线可以同时含效果和性能基线，跨类型求交必然为空
     * @param boolean $DefaultSelected 每个评测类型默认选中该类型下第一个共同评测集 该类型没有共同评测集时不设默认项，由前端手工选择非共同项查看已有数据
     * @param array $MetricOptions 该评测项下的可选指标，按指标名升序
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = new ComparisonEvaluationSetKey();
            $this->Key->deserialize($param["Key"]);
        }

        if (array_key_exists("IsCommon",$param) and $param["IsCommon"] !== null) {
            $this->IsCommon = $param["IsCommon"];
        }

        if (array_key_exists("DefaultSelected",$param) and $param["DefaultSelected"] !== null) {
            $this->DefaultSelected = $param["DefaultSelected"];
        }

        if (array_key_exists("MetricOptions",$param) and $param["MetricOptions"] !== null) {
            $this->MetricOptions = [];
            foreach ($param["MetricOptions"] as $key => $value){
                $obj = new BaselineComparisonMetricOption();
                $obj->deserialize($value);
                array_push($this->MetricOptions, $obj);
            }
        }
    }
}
