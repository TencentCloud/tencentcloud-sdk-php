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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifySyncEndpointInfos请求参数结构体
 *
 * @method string getJobId() 获取任务id
 * @method void setJobId(string $JobId) 设置任务id
 * @method SyncDBEndpointInfos getEndpointInfo() 获取修改后的源库分片信息。只有SetId、Ip、Port支持修改，其余字段保持不变
 * @method void setEndpointInfo(SyncDBEndpointInfos $EndpointInfo) 设置修改后的源库分片信息。只有SetId、Ip、Port支持修改，其余字段保持不变
 */
class ModifySyncEndpointInfosRequest extends AbstractModel
{
    /**
     * @var string 任务id
     */
    public $JobId;

    /**
     * @var SyncDBEndpointInfos 修改后的源库分片信息。只有SetId、Ip、Port支持修改，其余字段保持不变
     */
    public $EndpointInfo;

    /**
     * @param string $JobId 任务id
     * @param SyncDBEndpointInfos $EndpointInfo 修改后的源库分片信息。只有SetId、Ip、Port支持修改，其余字段保持不变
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

        if (array_key_exists("EndpointInfo",$param) and $param["EndpointInfo"] !== null) {
            $this->EndpointInfo = new SyncDBEndpointInfos();
            $this->EndpointInfo->deserialize($param["EndpointInfo"]);
        }
    }
}
