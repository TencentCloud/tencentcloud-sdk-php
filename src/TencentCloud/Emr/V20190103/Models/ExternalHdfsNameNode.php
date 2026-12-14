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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 外部hdfs信息
 *
 * @method string getName() 获取<p>namenode名称</p>
 * @method void setName(string $Name) 设置<p>namenode名称</p>
 * @method string getRpcAddress() 获取<p>rpc地址</p>
 * @method void setRpcAddress(string $RpcAddress) 设置<p>rpc地址</p>
 * @method string getHttpAddress() 获取<p>http地址</p>
 * @method void setHttpAddress(string $HttpAddress) 设置<p>http地址</p>
 */
class ExternalHdfsNameNode extends AbstractModel
{
    /**
     * @var string <p>namenode名称</p>
     */
    public $Name;

    /**
     * @var string <p>rpc地址</p>
     */
    public $RpcAddress;

    /**
     * @var string <p>http地址</p>
     */
    public $HttpAddress;

    /**
     * @param string $Name <p>namenode名称</p>
     * @param string $RpcAddress <p>rpc地址</p>
     * @param string $HttpAddress <p>http地址</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("RpcAddress",$param) and $param["RpcAddress"] !== null) {
            $this->RpcAddress = $param["RpcAddress"];
        }

        if (array_key_exists("HttpAddress",$param) and $param["HttpAddress"] !== null) {
            $this->HttpAddress = $param["HttpAddress"];
        }
    }
}
