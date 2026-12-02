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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 设备激活结果数据
 *
 * @method string getModelId() 获取<p>模板ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelId(string $ModelId) 设置<p>模板ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSn() 获取<p>SN信息</p>
 * @method void setSn(string $Sn) 设置<p>SN信息</p>
 * @method integer getErrCode() 获取<p>设备激活结果（错误码）</p><p>枚举值：</p><ul><li>0： 激活成功</li><li>50011： 系统错误</li><li>50012： 产品不存在</li><li>50013： 设备不存在</li><li>50014： 产品无权限</li><li>50015： 不是音视频产品</li><li>50016： SN格式错误</li><li>50017： 激活码类型错误</li><li>50018： 激活次数限频</li><li>50019： 激活码不足</li><li>50020： SN已暂停</li></ul>
 * @method void setErrCode(integer $ErrCode) 设置<p>设备激活结果（错误码）</p><p>枚举值：</p><ul><li>0： 激活成功</li><li>50011： 系统错误</li><li>50012： 产品不存在</li><li>50013： 设备不存在</li><li>50014： 产品无权限</li><li>50015： 不是音视频产品</li><li>50016： SN格式错误</li><li>50017： 激活码类型错误</li><li>50018： 激活次数限频</li><li>50019： 激活码不足</li><li>50020： SN已暂停</li></ul>
 * @method string getErrMessage() 获取<p>错误信息</p>
 * @method void setErrMessage(string $ErrMessage) 设置<p>错误信息</p>
 * @method integer getExpireTime() 获取<p>过期时间</p>
 * @method void setExpireTime(integer $ExpireTime) 设置<p>过期时间</p>
 */
class DeviceActiveResult extends AbstractModel
{
    /**
     * @var string <p>模板ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @deprecated
     */
    public $ModelId;

    /**
     * @var string <p>SN信息</p>
     */
    public $Sn;

    /**
     * @var integer <p>设备激活结果（错误码）</p><p>枚举值：</p><ul><li>0： 激活成功</li><li>50011： 系统错误</li><li>50012： 产品不存在</li><li>50013： 设备不存在</li><li>50014： 产品无权限</li><li>50015： 不是音视频产品</li><li>50016： SN格式错误</li><li>50017： 激活码类型错误</li><li>50018： 激活次数限频</li><li>50019： 激活码不足</li><li>50020： SN已暂停</li></ul>
     */
    public $ErrCode;

    /**
     * @var string <p>错误信息</p>
     */
    public $ErrMessage;

    /**
     * @var integer <p>过期时间</p>
     */
    public $ExpireTime;

    /**
     * @param string $ModelId <p>模板ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Sn <p>SN信息</p>
     * @param integer $ErrCode <p>设备激活结果（错误码）</p><p>枚举值：</p><ul><li>0： 激活成功</li><li>50011： 系统错误</li><li>50012： 产品不存在</li><li>50013： 设备不存在</li><li>50014： 产品无权限</li><li>50015： 不是音视频产品</li><li>50016： SN格式错误</li><li>50017： 激活码类型错误</li><li>50018： 激活次数限频</li><li>50019： 激活码不足</li><li>50020： SN已暂停</li></ul>
     * @param string $ErrMessage <p>错误信息</p>
     * @param integer $ExpireTime <p>过期时间</p>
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
        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("Sn",$param) and $param["Sn"] !== null) {
            $this->Sn = $param["Sn"];
        }

        if (array_key_exists("ErrCode",$param) and $param["ErrCode"] !== null) {
            $this->ErrCode = $param["ErrCode"];
        }

        if (array_key_exists("ErrMessage",$param) and $param["ErrMessage"] !== null) {
            $this->ErrMessage = $param["ErrMessage"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }
    }
}
