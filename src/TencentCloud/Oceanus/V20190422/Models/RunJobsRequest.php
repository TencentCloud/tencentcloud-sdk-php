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
 * RunJobs请求参数结构体
 *
 * @method array getRunJobDescriptions() 获取<p>批量启动作业的描述信息</p>
 * @method void setRunJobDescriptions(array $RunJobDescriptions) 设置<p>批量启动作业的描述信息</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 */
class RunJobsRequest extends AbstractModel
{
    /**
     * @var array <p>批量启动作业的描述信息</p>
     */
    public $RunJobDescriptions;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @param array $RunJobDescriptions <p>批量启动作业的描述信息</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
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
        if (array_key_exists("RunJobDescriptions",$param) and $param["RunJobDescriptions"] !== null) {
            $this->RunJobDescriptions = [];
            foreach ($param["RunJobDescriptions"] as $key => $value){
                $obj = new RunJobDescription();
                $obj->deserialize($value);
                array_push($this->RunJobDescriptions, $obj);
            }
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }
    }
}
