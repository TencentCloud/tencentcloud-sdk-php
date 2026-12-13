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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RocketMQ消费组配置信息
 *
 * @method string getNamespace() 获取<p>命名空间</p>
 * @method void setNamespace(string $Namespace) 设置<p>命名空间</p>
 * @method string getGroupName() 获取<p>消费组名称</p>
 * @method void setGroupName(string $GroupName) 设置<p>消费组名称</p>
 * @method boolean getConsumeBroadcastEnable() 获取<p>是否开启广播消费</p>
 * @method void setConsumeBroadcastEnable(boolean $ConsumeBroadcastEnable) 设置<p>是否开启广播消费</p>
 * @method boolean getConsumeEnable() 获取<p>是否开启消费</p>
 * @method void setConsumeEnable(boolean $ConsumeEnable) 设置<p>是否开启消费</p>
 * @method string getRemark() 获取<p>备注信息</p>
 * @method void setRemark(string $Remark) 设置<p>备注信息</p>
 * @method string getConsumerGroupType() 获取<p>协议类型，支持以下枚举值<br>TCP;<br>HTTP;</p>
 * @method void setConsumerGroupType(string $ConsumerGroupType) 设置<p>协议类型，支持以下枚举值<br>TCP;<br>HTTP;</p>
 * @method array getTagList() 获取<p>绑定的标签列表</p>
 * @method void setTagList(array $TagList) 设置<p>绑定的标签列表</p>
 */
class RocketMQGroupConfig extends AbstractModel
{
    /**
     * @var string <p>命名空间</p>
     */
    public $Namespace;

    /**
     * @var string <p>消费组名称</p>
     */
    public $GroupName;

    /**
     * @var boolean <p>是否开启广播消费</p>
     */
    public $ConsumeBroadcastEnable;

    /**
     * @var boolean <p>是否开启消费</p>
     */
    public $ConsumeEnable;

    /**
     * @var string <p>备注信息</p>
     */
    public $Remark;

    /**
     * @var string <p>协议类型，支持以下枚举值<br>TCP;<br>HTTP;</p>
     */
    public $ConsumerGroupType;

    /**
     * @var array <p>绑定的标签列表</p>
     */
    public $TagList;

    /**
     * @param string $Namespace <p>命名空间</p>
     * @param string $GroupName <p>消费组名称</p>
     * @param boolean $ConsumeBroadcastEnable <p>是否开启广播消费</p>
     * @param boolean $ConsumeEnable <p>是否开启消费</p>
     * @param string $Remark <p>备注信息</p>
     * @param string $ConsumerGroupType <p>协议类型，支持以下枚举值<br>TCP;<br>HTTP;</p>
     * @param array $TagList <p>绑定的标签列表</p>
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
        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("ConsumeBroadcastEnable",$param) and $param["ConsumeBroadcastEnable"] !== null) {
            $this->ConsumeBroadcastEnable = $param["ConsumeBroadcastEnable"];
        }

        if (array_key_exists("ConsumeEnable",$param) and $param["ConsumeEnable"] !== null) {
            $this->ConsumeEnable = $param["ConsumeEnable"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("ConsumerGroupType",$param) and $param["ConsumerGroupType"] !== null) {
            $this->ConsumerGroupType = $param["ConsumerGroupType"];
        }

        if (array_key_exists("TagList",$param) and $param["TagList"] !== null) {
            $this->TagList = [];
            foreach ($param["TagList"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagList, $obj);
            }
        }
    }
}
