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
 * 针对当前评测集、当前评测指标的某一条数据的每个阶段处理过程
 *
 * @method string getType() 获取Type 步骤类型
- PREPROCESS： 前处理
- JUDGE_MODEL：裁判模型打分
- POSTPROCESS：后处理
 * @method void setType(string $Type) 设置Type 步骤类型
- PREPROCESS： 前处理
- JUDGE_MODEL：裁判模型打分
- POSTPROCESS：后处理
 * @method PreProcessDetail getPreProcessDetail() 获取前处理详情
 * @method void setPreProcessDetail(PreProcessDetail $PreProcessDetail) 设置前处理详情
 * @method JudgeModelDetail getJudgeModelDetail() 获取裁判模型打分详情
 * @method void setJudgeModelDetail(JudgeModelDetail $JudgeModelDetail) 设置裁判模型打分详情
 * @method PostProcessDetail getPostProcessDetail() 获取后处理详情
 * @method void setPostProcessDetail(PostProcessDetail $PostProcessDetail) 设置后处理详情
 * @method boolean getIsDefault() 获取该结果是否是平台默认添加的步骤而产生的
 * @method void setIsDefault(boolean $IsDefault) 设置该结果是否是平台默认添加的步骤而产生的
 */
class PipelineItemResult extends AbstractModel
{
    /**
     * @var string Type 步骤类型
- PREPROCESS： 前处理
- JUDGE_MODEL：裁判模型打分
- POSTPROCESS：后处理
     */
    public $Type;

    /**
     * @var PreProcessDetail 前处理详情
     */
    public $PreProcessDetail;

    /**
     * @var JudgeModelDetail 裁判模型打分详情
     */
    public $JudgeModelDetail;

    /**
     * @var PostProcessDetail 后处理详情
     */
    public $PostProcessDetail;

    /**
     * @var boolean 该结果是否是平台默认添加的步骤而产生的
     */
    public $IsDefault;

    /**
     * @param string $Type Type 步骤类型
- PREPROCESS： 前处理
- JUDGE_MODEL：裁判模型打分
- POSTPROCESS：后处理
     * @param PreProcessDetail $PreProcessDetail 前处理详情
     * @param JudgeModelDetail $JudgeModelDetail 裁判模型打分详情
     * @param PostProcessDetail $PostProcessDetail 后处理详情
     * @param boolean $IsDefault 该结果是否是平台默认添加的步骤而产生的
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("PreProcessDetail",$param) and $param["PreProcessDetail"] !== null) {
            $this->PreProcessDetail = new PreProcessDetail();
            $this->PreProcessDetail->deserialize($param["PreProcessDetail"]);
        }

        if (array_key_exists("JudgeModelDetail",$param) and $param["JudgeModelDetail"] !== null) {
            $this->JudgeModelDetail = new JudgeModelDetail();
            $this->JudgeModelDetail->deserialize($param["JudgeModelDetail"]);
        }

        if (array_key_exists("PostProcessDetail",$param) and $param["PostProcessDetail"] !== null) {
            $this->PostProcessDetail = new PostProcessDetail();
            $this->PostProcessDetail->deserialize($param["PostProcessDetail"]);
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }
    }
}
