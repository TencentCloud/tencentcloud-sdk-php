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
 * 外部HDFS信息
 *
 * @method boolean getDepend() 获取<p>是否依赖外部</p>
 * @method void setDepend(boolean $Depend) 设置<p>是否依赖外部</p>
 * @method string getNameService() 获取<p>namenode服务id</p>
 * @method void setNameService(string $NameService) 设置<p>namenode服务id</p>
 * @method array getNameNodes() 获取<p>namenode地址</p>
 * @method void setNameNodes(array $NameNodes) 设置<p>namenode地址</p>
 */
class ExternalHdfsInfo extends AbstractModel
{
    /**
     * @var boolean <p>是否依赖外部</p>
     */
    public $Depend;

    /**
     * @var string <p>namenode服务id</p>
     */
    public $NameService;

    /**
     * @var array <p>namenode地址</p>
     */
    public $NameNodes;

    /**
     * @param boolean $Depend <p>是否依赖外部</p>
     * @param string $NameService <p>namenode服务id</p>
     * @param array $NameNodes <p>namenode地址</p>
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
        if (array_key_exists("Depend",$param) and $param["Depend"] !== null) {
            $this->Depend = $param["Depend"];
        }

        if (array_key_exists("NameService",$param) and $param["NameService"] !== null) {
            $this->NameService = $param["NameService"];
        }

        if (array_key_exists("NameNodes",$param) and $param["NameNodes"] !== null) {
            $this->NameNodes = [];
            foreach ($param["NameNodes"] as $key => $value){
                $obj = new ExternalHdfsNameNode();
                $obj->deserialize($value);
                array_push($this->NameNodes, $obj);
            }
        }
    }
}
