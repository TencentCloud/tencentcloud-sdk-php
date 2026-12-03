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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateJobFromDefinition请求参数结构体
 *
 * @method string getJobDefinitionId() 获取<p>作业定义 ID（由 CreateJobDefinition 返回）。必填。</p>
 * @method void setJobDefinitionId(string $JobDefinitionId) 设置<p>作业定义 ID（由 CreateJobDefinition 返回）。必填。</p>
 * @method string getJobSource() 获取<p>任务渠道标签：非空则覆盖定义上的渠道，否则继承定义值。</p>
 * @method void setJobSource(string $JobSource) 设置<p>任务渠道标签：非空则覆盖定义上的渠道，否则继承定义值。</p>
 * @method string getSourceExtra() 获取<p>任务子渠道标签：非空则覆盖定义上的子渠道，否则继承定义值。</p>
 * @method void setSourceExtra(string $SourceExtra) 设置<p>任务子渠道标签：非空则覆盖定义上的子渠道，否则继承定义值。</p>
 */
class CreateJobFromDefinitionRequest extends AbstractModel
{
    /**
     * @var string <p>作业定义 ID（由 CreateJobDefinition 返回）。必填。</p>
     */
    public $JobDefinitionId;

    /**
     * @var string <p>任务渠道标签：非空则覆盖定义上的渠道，否则继承定义值。</p>
     */
    public $JobSource;

    /**
     * @var string <p>任务子渠道标签：非空则覆盖定义上的子渠道，否则继承定义值。</p>
     */
    public $SourceExtra;

    /**
     * @param string $JobDefinitionId <p>作业定义 ID（由 CreateJobDefinition 返回）。必填。</p>
     * @param string $JobSource <p>任务渠道标签：非空则覆盖定义上的渠道，否则继承定义值。</p>
     * @param string $SourceExtra <p>任务子渠道标签：非空则覆盖定义上的子渠道，否则继承定义值。</p>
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
        if (array_key_exists("JobDefinitionId",$param) and $param["JobDefinitionId"] !== null) {
            $this->JobDefinitionId = $param["JobDefinitionId"];
        }

        if (array_key_exists("JobSource",$param) and $param["JobSource"] !== null) {
            $this->JobSource = $param["JobSource"];
        }

        if (array_key_exists("SourceExtra",$param) and $param["SourceExtra"] !== null) {
            $this->SourceExtra = $param["SourceExtra"];
        }
    }
}
