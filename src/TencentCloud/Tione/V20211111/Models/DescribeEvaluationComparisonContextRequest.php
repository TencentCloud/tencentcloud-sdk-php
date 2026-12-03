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
 * DescribeEvaluationComparisonContext请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getModels() 获取初始化模式使用；与 ModelTemplateSelections 必须且只能填写一个
 * @method void setModels(array $Models) 设置初始化模式使用；与 ModelTemplateSelections 必须且只能填写一个
 * @method array getModelTemplateSelections() 获取显式模板模式使用；与 Models 必须且只能填写一个
 * @method void setModelTemplateSelections(array $ModelTemplateSelections) 设置显式模板模式使用；与 Models 必须且只能填写一个
 * @method array getCurrentTasks() 获取可选；未指定的分组使用最新 completed execution
 * @method void setCurrentTasks(array $CurrentTasks) 设置可选；未指定的分组使用最新 completed execution
 */
class DescribeEvaluationComparisonContextRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array 初始化模式使用；与 ModelTemplateSelections 必须且只能填写一个
     */
    public $Models;

    /**
     * @var array 显式模板模式使用；与 Models 必须且只能填写一个
     */
    public $ModelTemplateSelections;

    /**
     * @var array 可选；未指定的分组使用最新 completed execution
     */
    public $CurrentTasks;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $Models 初始化模式使用；与 ModelTemplateSelections 必须且只能填写一个
     * @param array $ModelTemplateSelections 显式模板模式使用；与 Models 必须且只能填写一个
     * @param array $CurrentTasks 可选；未指定的分组使用最新 completed execution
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

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new ComparisonModelIdentity();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("ModelTemplateSelections",$param) and $param["ModelTemplateSelections"] !== null) {
            $this->ModelTemplateSelections = [];
            foreach ($param["ModelTemplateSelections"] as $key => $value){
                $obj = new ComparisonModelTemplateSelection();
                $obj->deserialize($value);
                array_push($this->ModelTemplateSelections, $obj);
            }
        }

        if (array_key_exists("CurrentTasks",$param) and $param["CurrentTasks"] !== null) {
            $this->CurrentTasks = [];
            foreach ($param["CurrentTasks"] as $key => $value){
                $obj = new ComparisonCurrentTaskSelection();
                $obj->deserialize($value);
                array_push($this->CurrentTasks, $obj);
            }
        }
    }
}
