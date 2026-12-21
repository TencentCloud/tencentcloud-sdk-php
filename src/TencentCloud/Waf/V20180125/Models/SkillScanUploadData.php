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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * skills 上检测接口返回信息
 *
 * @method string getContentHash() 获取<p>检测任务唯一标识，用于轮询查询接口 DescribeSkillSecScanResult</p>
 * @method void setContentHash(string $ContentHash) 设置<p>检测任务唯一标识，用于轮询查询接口 DescribeSkillSecScanResult</p>
 * @method string getStatus() 获取<p>固定为 scanning，表示任务已接收</p>
 * @method void setStatus(string $Status) 设置<p>固定为 scanning，表示任务已接收</p>
 * @method string getMessage() 获取<p>可读的操作结果描述</p>
 * @method void setMessage(string $Message) 设置<p>可读的操作结果描述</p>
 */
class SkillScanUploadData extends AbstractModel
{
    /**
     * @var string <p>检测任务唯一标识，用于轮询查询接口 DescribeSkillSecScanResult</p>
     */
    public $ContentHash;

    /**
     * @var string <p>固定为 scanning，表示任务已接收</p>
     */
    public $Status;

    /**
     * @var string <p>可读的操作结果描述</p>
     */
    public $Message;

    /**
     * @param string $ContentHash <p>检测任务唯一标识，用于轮询查询接口 DescribeSkillSecScanResult</p>
     * @param string $Status <p>固定为 scanning，表示任务已接收</p>
     * @param string $Message <p>可读的操作结果描述</p>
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
        if (array_key_exists("ContentHash",$param) and $param["ContentHash"] !== null) {
            $this->ContentHash = $param["ContentHash"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }
    }
}
