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
namespace TencentCloud\Tcr\V20190924\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 同步规则
 *
 * @method string getName() 获取<p>同步规则名称</p>
 * @method void setName(string $Name) 设置<p>同步规则名称</p>
 * @method string getDestNamespace() 获取<p>目标命名空间</p>
 * @method void setDestNamespace(string $DestNamespace) 设置<p>目标命名空间</p>
 * @method boolean getOverride() 获取<p>是否覆盖</p>
 * @method void setOverride(boolean $Override) 设置<p>是否覆盖</p>
 * @method array getFilters() 获取<p>同步过滤条件</p>
 * @method void setFilters(array $Filters) 设置<p>同步过滤条件</p>
 * @method boolean getDeletion() 获取<p>是否同步删除事件</p>
 * @method void setDeletion(boolean $Deletion) 设置<p>是否同步删除事件</p>
 * @method boolean getEnabled() 获取<p>是否开启配置</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启配置</p>
 */
class ReplicationRule extends AbstractModel
{
    /**
     * @var string <p>同步规则名称</p>
     */
    public $Name;

    /**
     * @var string <p>目标命名空间</p>
     */
    public $DestNamespace;

    /**
     * @var boolean <p>是否覆盖</p>
     */
    public $Override;

    /**
     * @var array <p>同步过滤条件</p>
     */
    public $Filters;

    /**
     * @var boolean <p>是否同步删除事件</p>
     */
    public $Deletion;

    /**
     * @var boolean <p>是否开启配置</p>
     */
    public $Enabled;

    /**
     * @param string $Name <p>同步规则名称</p>
     * @param string $DestNamespace <p>目标命名空间</p>
     * @param boolean $Override <p>是否覆盖</p>
     * @param array $Filters <p>同步过滤条件</p>
     * @param boolean $Deletion <p>是否同步删除事件</p>
     * @param boolean $Enabled <p>是否开启配置</p>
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

        if (array_key_exists("DestNamespace",$param) and $param["DestNamespace"] !== null) {
            $this->DestNamespace = $param["DestNamespace"];
        }

        if (array_key_exists("Override",$param) and $param["Override"] !== null) {
            $this->Override = $param["Override"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new ReplicationFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Deletion",$param) and $param["Deletion"] !== null) {
            $this->Deletion = $param["Deletion"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
