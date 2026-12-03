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
 * DescribeComparisonResults请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getObjectiveEvaluationIds() 获取指定用户选了哪些客观评测任务
 * @method void setObjectiveEvaluationIds(array $ObjectiveEvaluationIds) 设置指定用户选了哪些客观评测任务
 * @method array getSubjectiveEvaluationIds() 获取指定用户选了哪些主观评测任务
 * @method void setSubjectiveEvaluationIds(array $SubjectiveEvaluationIds) 设置指定用户选了哪些主观评测任务
 * @method array getEvaluationSuites() 获取指定客观评测选了哪些开源数据集
 * @method void setEvaluationSuites(array $EvaluationSuites) 设置指定客观评测选了哪些开源数据集
 * @method array getSubjectiveDatasets() 获取指定主观评测选了哪些评测集
 * @method void setSubjectiveDatasets(array $SubjectiveDatasets) 设置指定主观评测选了哪些评测集
 * @method array getModelsForObjevals() 获取指定客观评测选了哪些模型
 * @method void setModelsForObjevals(array $ModelsForObjevals) 设置指定客观评测选了哪些模型
 * @method array getModelsForSubevals() 获取指定主观评测选了哪些模型
 * @method void setModelsForSubevals(array $ModelsForSubevals) 设置指定主观评测选了哪些模型
 * @method boolean getReset() 获取是否重置
 * @method void setReset(boolean $Reset) 设置是否重置
 */
class DescribeComparisonResultsRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array 指定用户选了哪些客观评测任务
     */
    public $ObjectiveEvaluationIds;

    /**
     * @var array 指定用户选了哪些主观评测任务
     */
    public $SubjectiveEvaluationIds;

    /**
     * @var array 指定客观评测选了哪些开源数据集
     */
    public $EvaluationSuites;

    /**
     * @var array 指定主观评测选了哪些评测集
     */
    public $SubjectiveDatasets;

    /**
     * @var array 指定客观评测选了哪些模型
     */
    public $ModelsForObjevals;

    /**
     * @var array 指定主观评测选了哪些模型
     */
    public $ModelsForSubevals;

    /**
     * @var boolean 是否重置
     */
    public $Reset;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $ObjectiveEvaluationIds 指定用户选了哪些客观评测任务
     * @param array $SubjectiveEvaluationIds 指定用户选了哪些主观评测任务
     * @param array $EvaluationSuites 指定客观评测选了哪些开源数据集
     * @param array $SubjectiveDatasets 指定主观评测选了哪些评测集
     * @param array $ModelsForObjevals 指定客观评测选了哪些模型
     * @param array $ModelsForSubevals 指定主观评测选了哪些模型
     * @param boolean $Reset 是否重置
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("ObjectiveEvaluationIds",$param) and $param["ObjectiveEvaluationIds"] !== null) {
            $this->ObjectiveEvaluationIds = $param["ObjectiveEvaluationIds"];
        }

        if (array_key_exists("SubjectiveEvaluationIds",$param) and $param["SubjectiveEvaluationIds"] !== null) {
            $this->SubjectiveEvaluationIds = $param["SubjectiveEvaluationIds"];
        }

        if (array_key_exists("EvaluationSuites",$param) and $param["EvaluationSuites"] !== null) {
            $this->EvaluationSuites = $param["EvaluationSuites"];
        }

        if (array_key_exists("SubjectiveDatasets",$param) and $param["SubjectiveDatasets"] !== null) {
            $this->SubjectiveDatasets = [];
            foreach ($param["SubjectiveDatasets"] as $key => $value){
                $obj = new SimpleCFSConfig();
                $obj->deserialize($value);
                array_push($this->SubjectiveDatasets, $obj);
            }
        }

        if (array_key_exists("ModelsForObjevals",$param) and $param["ModelsForObjevals"] !== null) {
            $this->ModelsForObjevals = [];
            foreach ($param["ModelsForObjevals"] as $key => $value){
                $obj = new WhichModel();
                $obj->deserialize($value);
                array_push($this->ModelsForObjevals, $obj);
            }
        }

        if (array_key_exists("ModelsForSubevals",$param) and $param["ModelsForSubevals"] !== null) {
            $this->ModelsForSubevals = [];
            foreach ($param["ModelsForSubevals"] as $key => $value){
                $obj = new WhichModel();
                $obj->deserialize($value);
                array_push($this->ModelsForSubevals, $obj);
            }
        }

        if (array_key_exists("Reset",$param) and $param["Reset"] !== null) {
            $this->Reset = $param["Reset"];
        }
    }
}
