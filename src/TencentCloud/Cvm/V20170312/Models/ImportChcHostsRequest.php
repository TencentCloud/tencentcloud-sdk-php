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
namespace TencentCloud\Cvm\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ImportChcHosts请求参数结构体
 *
 * @method array getChcHosts() 获取<p>待导入的服务器信息</p><p>批量导入最多 100 台设备</p>
 * @method void setChcHosts(array $ChcHosts) 设置<p>待导入的服务器信息</p><p>批量导入最多 100 台设备</p>
 */
class ImportChcHostsRequest extends AbstractModel
{
    /**
     * @var array <p>待导入的服务器信息</p><p>批量导入最多 100 台设备</p>
     */
    public $ChcHosts;

    /**
     * @param array $ChcHosts <p>待导入的服务器信息</p><p>批量导入最多 100 台设备</p>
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
        if (array_key_exists("ChcHosts",$param) and $param["ChcHosts"] !== null) {
            $this->ChcHosts = [];
            foreach ($param["ChcHosts"] as $key => $value){
                $obj = new ImportChcHost();
                $obj->deserialize($value);
                array_push($this->ChcHosts, $obj);
            }
        }
    }
}
