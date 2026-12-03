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
 * 对比中定位评测项的键；效果评测为类别加评测项ID，性能评测额外包含压测配置名称
 *
 * @method string getCategory() 获取评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method void setCategory(string $Category) 设置评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method string getEvaluationSetId() 获取评测项ID
 * @method void setEvaluationSetId(string $EvaluationSetId) 设置评测项ID
 * @method string getEvaluationSetName() 获取评测项名称，仅用于展示 同一评测项在不同历史基线中保存了不同名称时，取更新时间最新的基线中的名称
 * @method void setEvaluationSetName(string $EvaluationSetName) 设置评测项名称，仅用于展示 同一评测项在不同历史基线中保存了不同名称时，取更新时间最新的基线中的名称
 * @method string getConfigName() 获取压测配置名称，用于区分同一评测集下的不同压测配置 性能评测填写；效果评测恒为空。历史数据没有配置名称时为空，按空配置参与比较
 * @method void setConfigName(string $ConfigName) 设置压测配置名称，用于区分同一评测集下的不同压测配置 性能评测填写；效果评测恒为空。历史数据没有配置名称时为空，按空配置参与比较
 */
class ComparisonEvaluationSetKey extends AbstractModel
{
    /**
     * @var string 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     */
    public $Category;

    /**
     * @var string 评测项ID
     */
    public $EvaluationSetId;

    /**
     * @var string 评测项名称，仅用于展示 同一评测项在不同历史基线中保存了不同名称时，取更新时间最新的基线中的名称
     */
    public $EvaluationSetName;

    /**
     * @var string 压测配置名称，用于区分同一评测集下的不同压测配置 性能评测填写；效果评测恒为空。历史数据没有配置名称时为空，按空配置参与比较
     */
    public $ConfigName;

    /**
     * @param string $Category 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     * @param string $EvaluationSetId 评测项ID
     * @param string $EvaluationSetName 评测项名称，仅用于展示 同一评测项在不同历史基线中保存了不同名称时，取更新时间最新的基线中的名称
     * @param string $ConfigName 压测配置名称，用于区分同一评测集下的不同压测配置 性能评测填写；效果评测恒为空。历史数据没有配置名称时为空，按空配置参与比较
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
        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("EvaluationSetId",$param) and $param["EvaluationSetId"] !== null) {
            $this->EvaluationSetId = $param["EvaluationSetId"];
        }

        if (array_key_exists("EvaluationSetName",$param) and $param["EvaluationSetName"] !== null) {
            $this->EvaluationSetName = $param["EvaluationSetName"];
        }

        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }
    }
}
