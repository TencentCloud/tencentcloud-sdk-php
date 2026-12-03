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
 * DescribeJudgedDatumScoringDetail请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getTaskId() 获取任务ID
 * @method void setTaskId(string $TaskId) 设置任务ID
 * @method array getModelNames() 获取选择的模型的名称
 * @method void setModelNames(array $ModelNames) 设置选择的模型的名称
 * @method integer getDatasetIndex() 获取评测集索引，从1开始
 * @method void setDatasetIndex(integer $DatasetIndex) 设置评测集索引，从1开始
 * @method integer getDatumIndex() 获取该条数据是第几条，从1开始
 * @method void setDatumIndex(integer $DatumIndex) 设置该条数据是第几条，从1开始
 * @method string getMetricName() 获取评测指标名
 * @method void setMetricName(string $MetricName) 设置评测指标名
 */
class DescribeJudgedDatumScoringDetailRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string 任务ID
     */
    public $TaskId;

    /**
     * @var array 选择的模型的名称
     */
    public $ModelNames;

    /**
     * @var integer 评测集索引，从1开始
     */
    public $DatasetIndex;

    /**
     * @var integer 该条数据是第几条，从1开始
     */
    public $DatumIndex;

    /**
     * @var string 评测指标名
     */
    public $MetricName;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $TaskId 任务ID
     * @param array $ModelNames 选择的模型的名称
     * @param integer $DatasetIndex 评测集索引，从1开始
     * @param integer $DatumIndex 该条数据是第几条，从1开始
     * @param string $MetricName 评测指标名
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

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("DatumIndex",$param) and $param["DatumIndex"] !== null) {
            $this->DatumIndex = $param["DatumIndex"];
        }

        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }
    }
}
