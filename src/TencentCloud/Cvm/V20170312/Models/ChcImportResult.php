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
 * 单个 CHC 导入任务结果详情
 *
 * @method string getSerialNumber() 获取<p>服务器设备序列号</p>
 * @method void setSerialNumber(string $SerialNumber) 设置<p>服务器设备序列号</p>
 * @method string getChcId() 获取<p>CHC 唯一标识</p><p>仅当成功导入后值不为空</p>
 * @method void setChcId(string $ChcId) 设置<p>CHC 唯一标识</p><p>仅当成功导入后值不为空</p>
 * @method string getResult() 获取<p>服务器导入结果</p><p>枚举值：</p><ul><li>SUCCESS： 导入成功</li><li>FAILED： 导入失败</li><li>UNKNOWN： 未知异常，请联系技术支持</li></ul>
 * @method void setResult(string $Result) 设置<p>服务器导入结果</p><p>枚举值：</p><ul><li>SUCCESS： 导入成功</li><li>FAILED： 导入失败</li><li>UNKNOWN： 未知异常，请联系技术支持</li></ul>
 * @method string getErrorCode() 获取<p>导入错误码</p><p>枚举值：</p><ul><li>SN_NOT_FOUND_IN_CMDB： 该设备 SN 在 CMDB 中未找到，请确认设备已完成上架</li><li>INVALID_BUSINESS_MODULE： 该设备所属业务模块不正确，请确认设备已完成上架</li><li>SN_ALREADY_EXISTS： 该设备 SN 已导入，请勿重复操作</li></ul><p>仅当导入任务失败时值不为空；当 Result=UNKNOWN 时为空字符串</p>
 * @method void setErrorCode(string $ErrorCode) 设置<p>导入错误码</p><p>枚举值：</p><ul><li>SN_NOT_FOUND_IN_CMDB： 该设备 SN 在 CMDB 中未找到，请确认设备已完成上架</li><li>INVALID_BUSINESS_MODULE： 该设备所属业务模块不正确，请确认设备已完成上架</li><li>SN_ALREADY_EXISTS： 该设备 SN 已导入，请勿重复操作</li></ul><p>仅当导入任务失败时值不为空；当 Result=UNKNOWN 时为空字符串</p>
 * @method string getErrorMsg() 获取<p>导入错误信息</p><p>与错误码一一对应，人工可读信息</p>
 * @method void setErrorMsg(string $ErrorMsg) 设置<p>导入错误信息</p><p>与错误码一一对应，人工可读信息</p>
 */
class ChcImportResult extends AbstractModel
{
    /**
     * @var string <p>服务器设备序列号</p>
     */
    public $SerialNumber;

    /**
     * @var string <p>CHC 唯一标识</p><p>仅当成功导入后值不为空</p>
     */
    public $ChcId;

    /**
     * @var string <p>服务器导入结果</p><p>枚举值：</p><ul><li>SUCCESS： 导入成功</li><li>FAILED： 导入失败</li><li>UNKNOWN： 未知异常，请联系技术支持</li></ul>
     */
    public $Result;

    /**
     * @var string <p>导入错误码</p><p>枚举值：</p><ul><li>SN_NOT_FOUND_IN_CMDB： 该设备 SN 在 CMDB 中未找到，请确认设备已完成上架</li><li>INVALID_BUSINESS_MODULE： 该设备所属业务模块不正确，请确认设备已完成上架</li><li>SN_ALREADY_EXISTS： 该设备 SN 已导入，请勿重复操作</li></ul><p>仅当导入任务失败时值不为空；当 Result=UNKNOWN 时为空字符串</p>
     */
    public $ErrorCode;

    /**
     * @var string <p>导入错误信息</p><p>与错误码一一对应，人工可读信息</p>
     */
    public $ErrorMsg;

    /**
     * @param string $SerialNumber <p>服务器设备序列号</p>
     * @param string $ChcId <p>CHC 唯一标识</p><p>仅当成功导入后值不为空</p>
     * @param string $Result <p>服务器导入结果</p><p>枚举值：</p><ul><li>SUCCESS： 导入成功</li><li>FAILED： 导入失败</li><li>UNKNOWN： 未知异常，请联系技术支持</li></ul>
     * @param string $ErrorCode <p>导入错误码</p><p>枚举值：</p><ul><li>SN_NOT_FOUND_IN_CMDB： 该设备 SN 在 CMDB 中未找到，请确认设备已完成上架</li><li>INVALID_BUSINESS_MODULE： 该设备所属业务模块不正确，请确认设备已完成上架</li><li>SN_ALREADY_EXISTS： 该设备 SN 已导入，请勿重复操作</li></ul><p>仅当导入任务失败时值不为空；当 Result=UNKNOWN 时为空字符串</p>
     * @param string $ErrorMsg <p>导入错误信息</p><p>与错误码一一对应，人工可读信息</p>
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
        if (array_key_exists("SerialNumber",$param) and $param["SerialNumber"] !== null) {
            $this->SerialNumber = $param["SerialNumber"];
        }

        if (array_key_exists("ChcId",$param) and $param["ChcId"] !== null) {
            $this->ChcId = $param["ChcId"];
        }

        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("ErrorCode",$param) and $param["ErrorCode"] !== null) {
            $this->ErrorCode = $param["ErrorCode"];
        }

        if (array_key_exists("ErrorMsg",$param) and $param["ErrorMsg"] !== null) {
            $this->ErrorMsg = $param["ErrorMsg"];
        }
    }
}
