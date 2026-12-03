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
 * DescribeEvaluationJudgeAdjustmentResponse请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method EvalModel getModel() 获取调试推理待评测模型配置详情
 * @method void setModel(EvalModel $Model) 设置调试推理待评测模型配置详情
 * @method array getData() 获取调试推理数据
 * @method void setData(array $Data) 设置调试推理数据
 * @method SimpleCFSConfig getDataset() 获取数据集详情
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置数据集详情
 */
class DescribeEvaluationJudgeAdjustmentResponseRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var EvalModel 调试推理待评测模型配置详情
     */
    public $Model;

    /**
     * @var array 调试推理数据
     */
    public $Data;

    /**
     * @var SimpleCFSConfig 数据集详情
     */
    public $Dataset;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param EvalModel $Model 调试推理待评测模型配置详情
     * @param array $Data 调试推理数据
     * @param SimpleCFSConfig $Dataset 数据集详情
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

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new EvalModel();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }
    }
}
