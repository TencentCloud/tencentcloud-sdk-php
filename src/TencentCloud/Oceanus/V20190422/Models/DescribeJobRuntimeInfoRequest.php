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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeJobRuntimeInfo请求参数结构体
 *
 * @method string getJobId() 获取<p>作业ID</p>
 * @method void setJobId(string $JobId) 设置<p>作业ID</p>
 * @method string getWorkSpaceId() 获取<p>工作空间ID</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间ID</p>
 * @method array getIncludeInfo() 获取<p>作业运行信息 key</p>
 * @method void setIncludeInfo(array $IncludeInfo) 设置<p>作业运行信息 key</p>
 * @method string getJobInstanceSerialId() 获取<p>实例id</p>
 * @method void setJobInstanceSerialId(string $JobInstanceSerialId) 设置<p>实例id</p>
 */
class DescribeJobRuntimeInfoRequest extends AbstractModel
{
    /**
     * @var string <p>作业ID</p>
     */
    public $JobId;

    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkSpaceId;

    /**
     * @var array <p>作业运行信息 key</p>
     */
    public $IncludeInfo;

    /**
     * @var string <p>实例id</p>
     */
    public $JobInstanceSerialId;

    /**
     * @param string $JobId <p>作业ID</p>
     * @param string $WorkSpaceId <p>工作空间ID</p>
     * @param array $IncludeInfo <p>作业运行信息 key</p>
     * @param string $JobInstanceSerialId <p>实例id</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("IncludeInfo",$param) and $param["IncludeInfo"] !== null) {
            $this->IncludeInfo = $param["IncludeInfo"];
        }

        if (array_key_exists("JobInstanceSerialId",$param) and $param["JobInstanceSerialId"] !== null) {
            $this->JobInstanceSerialId = $param["JobInstanceSerialId"];
        }
    }
}
